<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\RentOrder;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RentOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = RentOrder::with(['customer', 'vehicle', 'contract']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by customer
        if ($request->has('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        // Filter by vehicle
        if ($request->has('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        $rentOrders = $query->paginate($request->get('per_page', 15));

        return response()->json($rentOrders);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'rent_date' => 'nullable|date',
            'return_date' => 'nullable|date|after:rent_date',
            'status' => 'nullable|in:draft,confirmed,completed,cancelled',
        ]);

        $rentOrder = RentOrder::create($validated);

        $rentOrder->load(['customer', 'vehicle']);

        return response()->json($rentOrder, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(RentOrder $rentOrder): JsonResponse
    {
        $rentOrder->load(['customer', 'vehicle', 'contract.payments', 'contract.handoverReport']);

        return response()->json($rentOrder);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RentOrder $rentOrder): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => 'sometimes|required|exists:customers,id',
            'vehicle_id' => 'sometimes|required|exists:vehicles,id',
            'rent_date' => 'nullable|date',
            'return_date' => 'nullable|date|after:rent_date',
            'status' => 'nullable|in:draft,confirmed,completed,cancelled',
        ]);

        $rentOrder->update($validated);

        $rentOrder->load(['customer', 'vehicle']);

        return response()->json($rentOrder);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RentOrder $rentOrder): JsonResponse
    {
        $rentOrder->delete();

        return response()->json(['message' => 'Rent order deleted successfully'], 200);
    }

    /**
     * Confirm a draft rent order.
     */
    public function confirm(RentOrder $rentOrder): JsonResponse
    {
        if ($rentOrder->confirm()) {
            return response()->json(['message' => 'Rent order confirmed successfully', 'rent_order' => $rentOrder]);
        }

        return response()->json(['message' => 'Cannot confirm rent order. Current status: ' . $rentOrder->status], 400);
    }

    /**
     * Complete a confirmed/active rent order.
     */
    public function complete(RentOrder $rentOrder): JsonResponse
    {
        if ($rentOrder->complete()) {
            return response()->json(['message' => 'Rent order completed successfully', 'rent_order' => $rentOrder]);
        }

        return response()->json(['message' => 'Cannot complete rent order. Current status: ' . $rentOrder->status], 400);
    }

}
