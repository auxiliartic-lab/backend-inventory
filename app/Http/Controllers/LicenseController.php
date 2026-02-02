<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\SoftwareLicense;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    public function index(Request $request, ?Company $company = null)
    {
        $query = SoftwareLicense::query()->with(['company']);

        if ($company) {
            $query->where('company_id', $company->id);
        }

        return response()->json($query->paginate());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'name' => ['required', 'string'],
            'key' => ['nullable', 'string'],
            'vendor' => ['required', 'string'],
            'start_date' => ['required', 'date'],
            'expiration_date' => ['required', 'date'],
            'type' => ['required', 'string'],
            'total_slots' => ['required', 'integer', 'min:1'],
            'collaborator_ids' => ['sometimes', 'array'],
            'collaborator_ids.*' => ['integer', 'exists:collaborators,id'],
            'equipment_ids' => ['sometimes', 'array'],
            'equipment_ids.*' => ['integer', 'exists:equipment,id'],
        ]);

        $collaboratorIds = $data['collaborator_ids'] ?? [];
        $equipmentIds = $data['equipment_ids'] ?? [];
        unset($data['collaborator_ids'], $data['equipment_ids']);

        $license = SoftwareLicense::create($data);
        $license->collaborators()->sync($collaboratorIds);
        $license->equipment()->sync($equipmentIds);

        $license->load(['company', 'collaborators', 'equipment']);

        return response()->json($license, 201);
    }

    public function show(SoftwareLicense $license)
    {
        $license->load(['company', 'collaborators', 'equipment']);

        return response()->json($license);
    }

    public function update(Request $request, SoftwareLicense $license)
    {
        $data = $request->validate([
            'company_id' => ['sometimes', 'exists:companies,id'],
            'name' => ['sometimes', 'string'],
            'key' => ['nullable', 'string'],
            'vendor' => ['sometimes', 'string'],
            'start_date' => ['sometimes', 'date'],
            'expiration_date' => ['sometimes', 'date'],
            'type' => ['sometimes', 'string'],
            'total_slots' => ['sometimes', 'integer', 'min:1'],
            'collaborator_ids' => ['sometimes', 'array'],
            'collaborator_ids.*' => ['integer', 'exists:collaborators,id'],
            'equipment_ids' => ['sometimes', 'array'],
            'equipment_ids.*' => ['integer', 'exists:equipment,id'],
        ]);

        $collaboratorIds = $data['collaborator_ids'] ?? null;
        $equipmentIds = $data['equipment_ids'] ?? null;
        unset($data['collaborator_ids'], $data['equipment_ids']);

        $license->update($data);

        if ($collaboratorIds !== null) {
            $license->collaborators()->sync($collaboratorIds);
        }
        if ($equipmentIds !== null) {
            $license->equipment()->sync($equipmentIds);
        }

        $license->load(['company', 'collaborators', 'equipment']);

        return response()->json($license);
    }

    public function destroy(SoftwareLicense $license)
    {
        $license->delete();

        return response()->json(null, 204);
    }
}

