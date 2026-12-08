<?php

namespace App\Http\Controllers;

use App\Enums\DocumentCategory;
use App\Enums\MaintenanceType;
use App\Http\Requests\StoreCarRequest;
use App\Models\Car;
use App\Models\OilSuggestion;
use App\Models\User;
use App\Services\CarCreationQuota;
use App\Services\CarHealthScore;
use App\Services\CostAnalytics;
use App\Services\MaintenanceStatuses;
use App\Services\NotificationService;
use App\Services\PlanFeatures;
use App\Services\ReferralService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Response;

class CarsController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService,
        protected CarCreationQuota $carCreationQuota,
        protected ReferralService $referrals,
    ) {}

    /**
     * Display a listing of the authenticated user's cars.
     */
    public function index(Request $request): Response
    {
        return inertia('Cars/Index', [
            'cars' => $request->user()
                ->cars()
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    /**
     * Show the form for creating a new car.
     */
    public function create(Request $request): Response
    {
        return inertia('Cars/Create', [
            'carAllowance' => [
                'limit' => $this->carCreationQuota->limit($request->user()),
                'remaining' => $this->carCreationQuota->remaining($request->user()),
                'resetsAt' => now()->endOfWeek()->toIso8601String(),
            ],
        ]);
    }

    /**
     * Store a newly created car.
     */
    public function store(StoreCarRequest $request): RedirectResponse
    {
        $car = DB::transaction(function () use ($request): Car {
            /** @var User $user */
            $user = User::query()->lockForUpdate()->findOrFail($request->user()->id);

            abort_unless(
                $this->carCreationQuota->canCreate($user),
                429,
                'Free accounts can add up to '.$this->carCreationQuota->limit($user).' cars per week. Your allowance resets next week.'
            );

            $car = $user->cars()->create($request->validated());
            $this->carCreationQuota->record($user, $car);

            return $car;
        });

        $this->referrals->qualify($request->user());

        // Send notification for car added
        $this->notificationService->send(
            $request->user(),
            'car_added',
            [
                'car_id' => $car->id,
                'car_make' => $car->make,
                'car_model' => $car->model,
                'car_year' => $car->year,
            ]
        );

        return redirect()
            ->route('cars.index')
            ->with('success', "Your {$car->year} {$car->make} {$car->model} was added to your garage.");
    }

    /**
     * Display the specified car.
     */
    public function show(
        Request $request,
        Car $car,
        CarHealthScore $healthScore,
        MaintenanceStatuses $maintenanceStatuses,
        CostAnalytics $costAnalytics,
        PlanFeatures $planFeatures,
    ): Response {
        $this->authorize('view', $car);

        // Load the latest oil change relationship to make it available in the frontend
        $car->load('oilChanges');
        $suggestion = OilSuggestion::where('source_hash', OilSuggestion::sourceHashFor($car))->first();

        $year = (int) $request->integer('year', now()->year);
        $canViewCostAnalytics = $planFeatures->costAnalytics($request->user());

        return inertia('Cars/Show', [
            'car' => $car,
            'recommendedInterval' => $suggestion?->suggestions_json,
            'health' => $healthScore->for($car),
            'maintenance' => collect($maintenanceStatuses->for($car))
                ->map(fn (array $entry): array => [
                    'type' => $entry['type']->value,
                    'label' => $entry['type']->label(),
                    'status' => $entry['status'],
                    'performed_at' => $entry['record']->performed_at->toDateString(),
                    'next_due_date' => $entry['record']->next_due_date?->toDateString(),
                    'next_due_mileage' => $entry['record']->next_due_mileage,
                ])
                ->values(),
            'maintenanceRecords' => $car->maintenanceRecords()
                ->orderByDesc('performed_at')->orderByDesc('id')->limit(10)->get()
                ->map(fn ($record): array => [
                    'id' => $record->id,
                    'type' => $record->type->value,
                    'label' => $record->type->label(),
                    'performed_at' => $record->performed_at->toDateString(),
                    'mileage' => $record->mileage,
                    'cost' => $record->cost,
                ]),
            'fuelLogs' => $car->fuelLogs()->orderByDesc('filled_at')->orderByDesc('id')->limit(10)->get()
                ->map(fn ($log): array => [
                    'id' => $log->id,
                    'filled_at' => $log->filled_at->toDateString(),
                    'mileage' => $log->mileage,
                    'liters' => $log->liters,
                    'cost' => $log->cost,
                ]),
            'costSummary' => $canViewCostAnalytics ? $costAnalytics->forYear($car, $year) : null,
            'yearlyCosts' => $canViewCostAnalytics ? $costAnalytics->yearly($car) : [],
            'canViewCostAnalytics' => $canViewCostAnalytics,
            'documents' => $car->documents()->orderByDesc('created_at')->orderByDesc('id')->get()
                ->map(fn ($document): array => [
                    'id' => $document->id,
                    'title' => $document->title,
                    'category' => $document->category->value,
                    'category_label' => $document->category->label(),
                    'original_filename' => $document->original_filename,
                    'size_bytes' => $document->size_bytes,
                    'mime_type' => $document->mime_type,
                    'expires_at' => $document->expires_at?->toDateString(),
                    'notes' => $document->notes,
                    'download_url' => route('cars.documents.download', [$car, $document]),
                ]),
            'canStoreDocuments' => $planFeatures->documentStorage($request->user()),
            'documentCategories' => collect(DocumentCategory::cases())
                ->map(fn (DocumentCategory $category): array => [
                    'value' => $category->value,
                    'label' => $category->label(),
                ]),
            'maintenanceTypes' => collect(MaintenanceType::cases())
                ->map(fn (MaintenanceType $type): array => [
                    'value' => $type->value,
                    'label' => $type->label(),
                    'interval_months' => $type->defaultIntervalMonths(),
                    'interval_mileage' => $type->defaultIntervalMileage(),
                ]),
        ]);
    }

    /**
     * Show the form for editing the specified car.
     */
    public function edit(Request $request, Car $car): Response
    {
        $this->authorize('update', $car);

        return inertia('Cars/Edit', [
            'car' => $car,
        ]);
    }

    /**
     * Update the specified car.
     */
    public function update(StoreCarRequest $request, Car $car): RedirectResponse
    {
        $this->authorize('update', $car);

        $car->update($request->validated());

        return redirect()
            ->route('cars.show', $car)
            ->with('success', "Your {$car->year} {$car->make} {$car->model} was updated.");
    }

    /**
     * Remove the specified car.
     */
    public function destroy(Request $request, Car $car): RedirectResponse
    {
        $this->authorize('delete', $car);

        $car->delete();

        return redirect()
            ->route('cars.index')
            ->with('success', 'Your car was deleted from your garage.');
    }
}
