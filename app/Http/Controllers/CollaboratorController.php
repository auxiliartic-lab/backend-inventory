<?php

namespace App\Http\Controllers;

use App\Models\Collaborator;
use App\Models\Company;
use Illuminate\Http\Request;

class CollaboratorController extends Controller
{
    public function index(Request $request, ?Company $company = null)
    {
        $query = Collaborator::query()->with(['company', 'site']);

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
            'first_name' => ['required', 'string'],
            'last_name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:collaborators,email'],
            'area' => ['required', 'string'],
            'cargo' => ['required', 'string'],
            'sex' => ['required', 'in:Male,Female'],
            'is_active' => ['boolean'],
        ]);

        $collaborator = Collaborator::create($data);

        return response()->json($collaborator, 201);
    }

    public function show(Collaborator $collaborator)
    {
        $collaborator->load(['company', 'site']);

        return response()->json($collaborator);
    }

    public function update(Request $request, Collaborator $collaborator)
    {
        $data = $request->validate([
            'company_id' => ['sometimes', 'exists:companies,id'],
            'site_id' => ['sometimes', 'exists:sites,id'],
            'first_name' => ['sometimes', 'string'],
            'last_name' => ['sometimes', 'string'],
            'email' => ['sometimes', 'email', 'unique:collaborators,email,' . $collaborator->id],
            'area' => ['sometimes', 'string'],
            'cargo' => ['sometimes', 'string'],
            'sex' => ['sometimes', 'in:Male,Female'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $collaborator->update($data);

        return response()->json($collaborator);
    }

    public function destroy(Collaborator $collaborator)
    {
        $collaborator->delete();

        return response()->json(null, 204);
    }

    /**
     * PATCH /api/collaborators/:id/toggle-status — alterna is_active.
     */
    public function toggleStatus(Collaborator $collaborator)
    {
        $collaborator->update(['is_active' => ! $collaborator->is_active]);

        return response()->json($collaborator);
    }

    /**
     * POST /api/collaborators/bulk — creación/actualización en lote (mínimo).
     */
    public function bulk(Request $request)
    {
        $data = $request->validate([
            'collaborators' => ['required', 'array'],
            'collaborators.*.company_id' => ['required', 'exists:companies,id'],
            'collaborators.*.site_id' => ['required', 'exists:sites,id'],
            'collaborators.*.first_name' => ['required', 'string'],
            'collaborators.*.last_name' => ['required', 'string'],
            'collaborators.*.email' => ['required', 'email'],
            'collaborators.*.area' => ['required', 'string'],
            'collaborators.*.cargo' => ['required', 'string'],
            'collaborators.*.sex' => ['required', 'in:Male,Female'],
            'collaborators.*.is_active' => ['sometimes', 'boolean'],
        ]);

        $created = [];
        foreach ($data['collaborators'] as $item) {
            $created[] = Collaborator::create(array_merge($item, ['is_active' => $item['is_active'] ?? true]));
        }

        return response()->json(['data' => $created], 201);
    }
}

