<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index(Request $request, ?Company $company = null)
    {
        $query = Equipment::query()->with(['company', 'site', 'assignee']);

        if ($company) {
            $query->where('company_id', $company->id);
        }

        return response()->json($query->paginate());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'site_id' => ['required', 'exists:sites,id'],
            'assigned_to' => ['nullable', 'exists:collaborators,id'],
            'type' => ['required', 'string'],
            'brand' => ['required', 'string'],
            'model' => ['required', 'string'],
            'serial_number' => ['required', 'string', 'unique:equipment,serial_number'],
            'status' => ['nullable', 'string'],
            'location' => ['required', 'string'],
            'purchase_date' => ['nullable', 'date'],
            'processor' => ['nullable', 'string'],
            'ram' => ['nullable', 'string'],
            'storage' => ['nullable', 'string'],
            'os' => ['nullable', 'string'],
            'peripheral_type' => ['nullable', 'string'],
        ]);

        $equipment = Equipment::create($data);

        return response()->json($equipment, 201);
    }

    public function show(Equipment $equipment)
    {
        $equipment->load(['company', 'site', 'assignee']);

        return response()->json($equipment);
    }

    public function update(Request $request, Equipment $equipment)
    {
        $data = $request->validate([
            'company_id' => ['sometimes', 'exists:companies,id'],
            'site_id' => ['sometimes', 'exists:sites,id'],
            'assigned_to' => ['nullable', 'exists:collaborators,id'],
            'type' => ['sometimes', 'string'],
            'brand' => ['sometimes', 'string'],
            'model' => ['sometimes', 'string'],
            'serial_number' => ['sometimes', 'string', 'unique:equipment,serial_number,' . $equipment->id],
            'status' => ['sometimes', 'string'],
            'location' => ['sometimes', 'string'],
            'purchase_date' => ['nullable', 'date'],
            'processor' => ['nullable', 'string'],
            'ram' => ['nullable', 'string'],
            'storage' => ['nullable', 'string'],
            'os' => ['nullable', 'string'],
            'peripheral_type' => ['nullable', 'string'],
        ]);

        $equipment->update($data);

        return response()->json($equipment);
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();

        return response()->json(null, 204);
    }
}

