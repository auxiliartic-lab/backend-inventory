<?php

namespace App\Http\Controllers;

use App\Models\Credential;
use Illuminate\Http\Request;

class CredentialController extends Controller
{
    public function index()
    {
        return response()->json(
            Credential::with(['company', 'collaborator', 'equipment'])->paginate()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'service' => ['required', 'string'],
            'username' => ['required', 'string'],
            'password' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'collaborator_id' => ['nullable', 'exists:collaborators,id'],
            'equipment_id' => ['nullable', 'exists:equipment,id'],
        ]);

        $credential = Credential::create($data);

        return response()->json($credential, 201);
    }

    public function show(Credential $credential)
    {
        $credential->load(['company', 'collaborator', 'equipment']);

        return response()->json($credential);
    }

    public function update(Request $request, Credential $credential)
    {
        $data = $request->validate([
            'company_id' => ['sometimes', 'exists:companies,id'],
            'service' => ['sometimes', 'string'],
            'username' => ['sometimes', 'string'],
            'password' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'collaborator_id' => ['nullable', 'exists:collaborators,id'],
            'equipment_id' => ['nullable', 'exists:equipment,id'],
        ]);

        $credential->update($data);

        return response()->json($credential);
    }

    public function destroy(Credential $credential)
    {
        $credential->delete();

        return response()->json(null, 204);
    }
}

