<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Owner;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use App\Models\CarPhoto;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cars = Car::with(['owner', 'photos'])->get();
        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        $owners = Owner::all();
        return view('cars.create', compact('owners'));
    }

    public function store(StoreCarRequest $request)
    {
        $car = Car::create(
            $request->only('reg_number', 'brand', 'model', 'owner_id')
        );

        if ($request->hasFile('photos')) {

            foreach ($request->file('photos') as $photo) {

                $path = $photo->store('cars', 'public');

                CarPhoto::create([
                    'car_id' => $car->id,
                    'path' => $path,
                ]);
            }
        }

        return redirect()->route('owners.index');
    }

    public function edit(Car $car)
    {
        $owners = Owner::all();
        return view('cars.edit', compact('car', 'owners'));
    }

    public function update(UpdateCarRequest $request, Car $car)
    {
        $car->update([
            'reg_number' => $request->reg_number,
            'brand' => $request->brand,
            'model' => $request->model,
            'owner_id' => $request->owner_id,
        ]);

        if ($request->hasFile('photos')) {

            foreach ($request->file('photos') as $photo) {

                $path = $photo->store('cars', 'public');

                CarPhoto::create([
                    'car_id' => $car->id,
                    'path' => $path,
                ]);
            }
        }

        return redirect()->route('cars.index');
    }

    public function destroy(Car $car)
    {
        $car->delete();

        return redirect()->route('owners.index');
    }
}
