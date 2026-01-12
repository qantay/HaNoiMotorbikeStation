<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Vehicle::with(['images', 'maintenance']);

        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by available status using scope
        if ($request->has('available') && $request->boolean('available')) {
            $query->available();
        }

        $vehicles = $query->paginate($request->get('per_page', 15));

        return response()->json($vehicles);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'plate_number' => 'required|string|max:20|unique:vehicles,plate_number',
            'brand' => 'nullable|string|max:50',
            'model' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:30',
            'category' => 'nullable|string|max:30',
            'status' => 'nullable|in:available,rented,maintenance',
            'daily_price' => 'nullable|numeric|min:0',
        ]);

        $vehicle = Vehicle::create($validated);

        return response()->json($vehicle, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehicle $vehicle): JsonResponse
    {
        $vehicle->load(['images', 'maintenance', 'rentOrders']);

        return response()->json($vehicle);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vehicle $vehicle): JsonResponse
    {
        $validated = $request->validate([
            'plate_number' => 'sometimes|required|string|max:20|unique:vehicles,plate_number,' . $vehicle->id,
            'brand' => 'nullable|string|max:50',
            'model' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:30',
            'category' => 'nullable|string|max:30',
            'status' => 'nullable|in:available,rented,maintenance',
            'daily_price' => 'nullable|numeric|min:0',
        ]);

        $vehicle->update($validated);

        return response()->json($vehicle);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehicle $vehicle): JsonResponse
    {
        $vehicle->delete();

        return response()->json(['message' => 'Vehicle deleted successfully'], 200);
    }
}
