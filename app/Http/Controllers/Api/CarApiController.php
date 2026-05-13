<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;

class CarApiController extends Controller
{
    // GET all cars
    public function index()
    {
        return response()->json(
            Car::with(['owner', 'photos'])->get()
        );
    }

    public function show(Car $car)
    {
        return response()->json(
            $car->load(['owner', 'photos'])
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reg_number' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'owner_id' => 'required|exists:owners,id',
        ]);

        $car = Car::create($validated);

        return response()->json($car, 201);
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'reg_number' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'owner_id' => 'required|exists:owners,id',
        ]);

        $car->update($validated);

        return response()->json($car);
    }

    public function destroy(Car $car)
    {
        $car->delete();

        return response()->json([
            'message' => 'Car deleted successfully'
        ]);
    }
}
