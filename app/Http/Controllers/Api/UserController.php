<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\UserResource;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // sin resource
        //$users = User::with(["role"])->get(); 
        //return response()->json($users);

        //------------

        // con resource
        $users = User::with(["role"])->get(); 
        return UserResource::collection($users)->additional(['meta' => 'Usuaris mostrats correctament']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        // sin resource
        //$user->load(['role', 'categories', 'categories.pivot']); // Carreguem les relacions 'role' i 'categories' amb la relació pivot
        //return response()->json($user);

        //---------------

        // con resource
        $user->load(['role', 'categories', 'categories.pivot']); // Carreguem les relacions 'role' i 'categories' amb la relació pivot
        return (new UserResource($user))->additional(['meta' => 'Usuari mostrat correctament']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
