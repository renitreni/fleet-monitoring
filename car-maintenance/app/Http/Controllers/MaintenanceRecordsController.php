<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMaintenanceRecordRequest;
use App\Models\Car;
use App\Models\MaintenanceRecord;
use Illuminate\Http\RedirectResponse;

class MaintenanceRecordsController extends Controller
{
    public function store(StoreMaintenanceRecordRequest $request, Car $car): RedirectResponse
    {
        $this->authorize('update', $car);

        $record = new MaintenanceRecord($request->validated());
        $record->car()->associate($car);
        $record->computeNextDue();
        $record->save();

        return redirect()
            ->route('cars.show', $car)
            ->with('success', sprintf('%s recorded. Next due on %s.', $record->type->label(), $record->next_due_date->format('M j, Y')));
    }

    public function destroy(Car $car, MaintenanceRecord $maintenanceRecord): RedirectResponse
    {
        $this->authorize('update', $car);

        abort_unless($maintenanceRecord->car_id === $car->id, 404);

        $maintenanceRecord->delete();

        return redirect()->route('cars.show', $car)->with('success', 'Maintenance record deleted.');
    }
}
