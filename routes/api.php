<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Prescription;
use App\Models\PrescriptionItem;

// Legacy: simple status update (kept for compatibility)
Route::post('/prescriptions/update-status', function(Request $request) {
    $request->validate([
        'prescription_id' => 'required|exists:prescriptions,id',
        'status'          => 'required|string'
    ]);

    $prescription = Prescription::find($request->prescription_id);
    $prescription->update(['status' => $request->status]);

    return response()->json(['message' => 'Status updated successfully']);
});

// NEW: Detailed dispense report from Pharmacy
Route::post('/prescriptions/dispense-report', function(Request $request) {
    $request->validate([
        'prescription_id'   => 'required|exists:prescriptions,id',
        'status'            => 'required|string',
        'dispensed_items'   => 'nullable|array',
        'unavailable_items' => 'nullable|array',
    ]);

    $prescription = Prescription::find($request->prescription_id);
    $prescription->update(['status' => $request->status]);

    // Update per-item dispense status based on pharmacy report
    if ($request->dispensed_items) {
        foreach ($request->dispensed_items as $dispensedItem) {
            PrescriptionItem::where('prescription_id', $prescription->id)
                ->where('medicine_name', $dispensedItem['medicine_name'])
                ->update(['dispense_status' => 'dispensed']);
        }
    }

    if ($request->unavailable_items) {
        foreach ($request->unavailable_items as $unavailableItem) {
            PrescriptionItem::where('prescription_id', $prescription->id)
                ->where('medicine_name', $unavailableItem['medicine_name'])
                ->update(['dispense_status' => 'unavailable']);
        }
    }

    return response()->json([
        'message'           => 'Dispense report received',
        'status'            => $request->status,
        'dispensed_count'   => count($request->dispensed_items ?? []),
        'unavailable_count' => count($request->unavailable_items ?? []),
    ]);
});