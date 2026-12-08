<?php

namespace App\Http\Controllers;

use App\Enums\DocumentCategory;
use App\Models\Car;
use App\Models\Document;
use App\Services\PlanFeatures;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentsController extends Controller
{
    /**
     * Store a newly uploaded document for the car.
     */
    public function store(Request $request, Car $car, PlanFeatures $features): RedirectResponse
    {
        $this->authorize('update', $car);

        abort_unless(
            $features->documentStorage($request->user()),
            403,
            'Document storage is a Premium feature.'
        );

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::enum(DocumentCategory::class)],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'expires_at' => ['nullable', 'date', 'after:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $file = $request->file('document');

        $path = $file->store('cars/'.$car->id, 'documents');

        $car->documents()->create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'original_filename' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
            'size_bytes' => $file->getSize() ?: 0,
            'expires_at' => $validated['expires_at'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Document uploaded.');
    }

    /**
     * Download a stored document.
     */
    public function download(Request $request, Car $car, Document $document): StreamedResponse
    {
        $this->authorize('view', $document);

        abort_if($document->car_id !== $car->id, 404);

        return Storage::disk('documents')->download($document->path, $document->original_filename);
    }

    /**
     * Remove the document and its stored file.
     */
    public function destroy(Request $request, Car $car, Document $document): RedirectResponse
    {
        $this->authorize('delete', $document);

        abort_if($document->car_id !== $car->id, 404);

        Storage::disk('documents')->delete($document->path);

        $document->delete();

        return back()->with('success', 'Document deleted.');
    }
}
