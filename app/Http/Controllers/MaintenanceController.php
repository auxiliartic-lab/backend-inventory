<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRecord;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        return response()->json(
            MaintenanceRecord::with(['company', 'equipment'])->paginate()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'equipment_id' => ['required', 'exists:equipment,id'],
            'date' => ['required', 'date'],
            'title' => ['required', 'string'],
            'description' => ['required', 'string'],
            'severity' => ['required', 'in:Moderate,Severe,TotalLoss'],
            'status' => ['nullable', 'in:Open,Closed'],
            'technician' => ['nullable', 'string'],
            'resolution_details' => ['nullable', 'string'],
            'resolution_date' => ['nullable', 'date'],
            'delivery_status' => ['nullable', 'in:Pending,Delivered'],
            'attachments' => ['nullable', 'array'],
        ]);

        $record = MaintenanceRecord::create($data);

        return response()->json($record, 201);
    }

    public function show(MaintenanceRecord $maintenance)
    {
        $maintenance->load(['company', 'equipment']);

        return response()->json($maintenance);
    }

    public function update(Request $request, MaintenanceRecord $maintenance)
    {
        $data = $request->validate([
            'company_id' => ['sometimes', 'exists:companies,id'],
            'equipment_id' => ['sometimes', 'exists:equipment,id'],
            'date' => ['sometimes', 'date'],
            'title' => ['sometimes', 'string'],
            'description' => ['sometimes', 'string'],
            'severity' => ['sometimes', 'in:Moderate,Severe,TotalLoss'],
            'status' => ['sometimes', 'in:Open,Closed'],
            'technician' => ['nullable', 'string'],
            'resolution_details' => ['nullable', 'string'],
            'resolution_date' => ['nullable', 'date'],
            'delivery_status' => ['nullable', 'in:Pending,Delivered'],
            'attachments' => ['nullable', 'array'],
        ]);

        $maintenance->update($data);

        return response()->json($maintenance);
    }

    public function destroy(MaintenanceRecord $maintenance)
    {
        $maintenance->delete();

        return response()->json(null, 204);
    }
}

