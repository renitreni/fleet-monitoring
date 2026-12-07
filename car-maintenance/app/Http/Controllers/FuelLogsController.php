<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFuelLogRequest;
use App\Models\Car;
use App\Models\FuelLog;
use Illuminate\Http\RedirectResponse;

class FuelLogsController extends Controller
{
    public function store(StoreFuelLogRequest $request, Car $car): RedirectResponse
    {
        $this->authorize('update', $car);

        $car->fuelLogs()->create($request->validated());

        return redirect()->route('cars.show', $car)->with('success', 'Fuel fill-up recorded.');
    }

    public function destroy(Car $car, FuelLog $fuelLog): RedirectResponse
    {
        $this->authorize('update', $car);

        abort_unless($fuelLog->car_id === $car->id, 404);

        $fuelLog->delete();

        return redirect()->route('cars.show', $car)->with('success', 'Fuel fill-up deleted.');
    }
}
