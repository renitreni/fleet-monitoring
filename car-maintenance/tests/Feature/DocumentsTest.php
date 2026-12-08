<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Document;
use App\Models\NotificationLog;
use App\Models\User;
use App\Notifications\DocumentExpiringNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_premium_users_can_upload_a_document_to_their_car(): void
    {
        Storage::fake('documents');
        $user = User::factory()->premium()->create();
        $car = Car::factory()->for($user)->create();

        $this->actingAs($user)
            ->from(route('cars.show', $car))
            ->post(route('cars.documents.store', $car), [
                'title' => 'Insurance policy',
                'category' => 'insurance',
                'document' => UploadedFile::fake()->create('policy.pdf', 100, 'application/pdf'),
                'expires_at' => now()->addMonth()->toDateString(),
                'notes' => 'Comprehensive coverage',
            ])
            ->assertRedirect(route('cars.show', $car))
            ->assertSessionHas('success', 'Document uploaded.');

        $document = Document::sole();
        $this->assertSame($user->id, $document->user_id);
        $this->assertSame($car->id, $document->car_id);
        $this->assertSame('policy.pdf', $document->original_filename);
        Storage::disk('documents')->assertExists($document->path);
    }

    public function test_free_users_cannot_upload_documents(): void
    {
        Storage::fake('documents');
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create();

        $this->actingAs($user)->post(route('cars.documents.store', $car), [
            'title' => 'Receipt',
            'category' => 'receipt',
            'document' => UploadedFile::fake()->create('receipt.pdf', 100, 'application/pdf'),
        ])->assertForbidden();

        $this->assertDatabaseCount('documents', 0);
        Storage::disk('documents')->assertDirectoryEmpty('cars');
    }

    public function test_document_uploads_reject_disallowed_file_types(): void
    {
        Storage::fake('documents');
        $user = User::factory()->premium()->create();
        $car = Car::factory()->for($user)->create();

        $this->actingAs($user)
            ->from(route('cars.show', $car))
            ->post(route('cars.documents.store', $car), [
                'title' => 'Unsafe upload',
                'category' => 'other',
                'document' => UploadedFile::fake()->create('script.php', 10, 'application/x-php'),
            ])
            ->assertRedirect(route('cars.show', $car))
            ->assertSessionHasErrors('document');

        $this->assertDatabaseCount('documents', 0);
    }

    public function test_owners_can_download_their_documents(): void
    {
        Storage::fake('documents');
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create();
        $document = Document::factory()->forCar($car)->create([
            'path' => 'cars/'.$car->id.'/policy.pdf',
            'original_filename' => 'policy.pdf',
        ]);
        Storage::disk('documents')->put($document->path, 'policy contents');

        $this->actingAs($user)
            ->get(route('cars.documents.download', [$car, $document]))
            ->assertDownload('policy.pdf');
    }

    public function test_other_users_cannot_download_or_delete_documents(): void
    {
        Storage::fake('documents');
        $owner = User::factory()->create();
        $car = Car::factory()->for($owner)->create();
        $document = Document::factory()->forCar($car)->create();
        Storage::disk('documents')->put($document->path, 'private');

        $this->actingAs(User::factory()->create())
            ->get(route('cars.documents.download', [$car, $document]))
            ->assertForbidden();
        $this->actingAs(User::factory()->create())
            ->delete(route('cars.documents.destroy', [$car, $document]))
            ->assertForbidden();

        $this->assertModelExists($document);
        Storage::disk('documents')->assertExists($document->path);
    }

    public function test_documents_cannot_be_accessed_through_an_unrelated_car_route(): void
    {
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create();
        $otherCar = Car::factory()->for($user)->create();
        $document = Document::factory()->forCar($car)->create();

        $this->actingAs($user)
            ->get(route('cars.documents.download', [$otherCar, $document]))
            ->assertNotFound();
    }

    public function test_deleting_a_document_removes_its_record_and_file(): void
    {
        Storage::fake('documents');
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create();
        $document = Document::factory()->forCar($car)->create();
        Storage::disk('documents')->put($document->path, 'receipt');

        $this->actingAs($user)
            ->from(route('cars.show', $car))
            ->delete(route('cars.documents.destroy', [$car, $document]))
            ->assertRedirect(route('cars.show', $car))
            ->assertSessionHas('success', 'Document deleted.');

        $this->assertModelMissing($document);
        Storage::disk('documents')->assertMissing($document->path);
    }

    public function test_expiry_command_notifies_once_per_day_for_expired_and_expiring_documents(): void
    {
        $this->travelTo('2026-12-07 08:20:00');
        $user = User::factory()->create();
        $car = Car::factory()->for($user)->create();
        $expired = Document::factory()->forCar($car)->create(['expires_at' => today()->subDay()]);
        $todayDocument = Document::factory()->forCar($car)->create(['expires_at' => today()]);
        $expiring = Document::factory()->forCar($car)->create(['expires_at' => today()->addDays(30)]);
        Document::factory()->forCar($car)->create(['expires_at' => today()->addDays(31)]);
        Document::factory()->forCar($car)->create(['expires_at' => null]);
        Notification::fake();

        $this->artisan('documents:check')->assertSuccessful();
        $this->artisan('documents:check')->assertSuccessful();

        Notification::assertSentToTimes($user, DocumentExpiringNotification::class, 3);
        Notification::assertSentTo($user, DocumentExpiringNotification::class, fn ($notification): bool => $notification->document->is($expired) && $notification->status === 'expired');
        Notification::assertSentTo($user, DocumentExpiringNotification::class, fn ($notification): bool => $notification->document->is($todayDocument) && $notification->status === 'expiring');
        Notification::assertSentTo($user, DocumentExpiringNotification::class, fn ($notification): bool => $notification->document->is($expiring) && $notification->status === 'expiring');
        $this->assertSame(3, NotificationLog::count());
    }
}
