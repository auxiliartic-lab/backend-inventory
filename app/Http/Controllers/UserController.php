<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return response()->json(User::paginate());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'username' => ['nullable', 'string', 'unique:users,username'],
            'role' => ['nullable', 'in:Administrador,Consultor'],
            'pin' => ['nullable', 'string'],
            'collaborator_id' => ['nullable', 'exists:collaborators,id'],
            'avatar' => ['nullable', 'string'],
        ]);

        $user = User::create($data);

        return response()->json($user, 201);
    }

    public function show(User $user)
    {
        return response()->json($user);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string'],
            'email' => ['sometimes', 'email', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8'],
            'username' => ['nullable', 'string', 'unique:users,username,' . $user->id],
            'role' => ['nullable', 'in:Administrador,Consultor'],
            'pin' => ['nullable', 'string'],
            'collaborator_id' => ['nullable', 'exists:collaborators,id'],
            'avatar' => ['nullable', 'string'],
        ]);

        if (isset($data['password']) && $data['password'] === null) {
            unset($data['password']);
        }

        $user->update($data);

        return response()->json($user);
    }

    public function destroy(User $user)
    {
        $user->delete();

        return response()->json(null, 204);
    }
}

