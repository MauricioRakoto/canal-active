<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    // GET /api/clients
    public function index()
    {
        $clients = Client::all();

        return response()->json([
            'success' => true,
            'data'    => $clients,
            'total'   => $clients->count(),
        ], 200);
    }

    // GET /api/clients/{id}
    public function show($id)
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $client,
        ], 200);
    }

    // POST /api/clients
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_client'    => 'required|string|max:100',
            'prenom_client' => 'required|string|max:100',
            'tel'           => 'nullable|string|max:50',
            'type'          => 'nullable|string|max:50',
            'heure_active'  => 'nullable|string|max:50',  // 👈 string au lieu de date_format
            'before'        => 'nullable|string|max:50',  // 👈 string au lieu de date
            'after'         => 'nullable|string|max:50',  // 👈 string au lieu de date
            'date_fin'      => 'nullable|date',
            'date_expirer'  => 'nullable|date',
        ]);

        $client = Client::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Client créé avec succès',
            'data'    => $client,
        ], 201);
    }

    // PUT /api/clients/{id}
    public function update(Request $request, $id)
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé',
            ], 404);
        }

        $validated = $request->validate([
            'nom_client'    => 'sometimes|string|max:100',
            'prenom_client' => 'sometimes|string|max:100',
            'tel'           => 'nullable|string|max:50',
            'type'          => 'nullable|string|max:50',
            'heure_active'  => 'nullable|string|max:50',  // 👈 string
            'before'        => 'nullable|string|max:50',  // 👈 string
            'after'         => 'nullable|string|max:50',  // 👈 string
            'date_fin'      => 'nullable|date',
            'date_expirer'  => 'nullable|date',
        ]);

        $client->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Client mis à jour avec succès',
            'data'    => $client,
        ], 200);
    }

    // DELETE /api/clients/{id}
    public function destroy($id)
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé',
            ], 404);
        }

        $client->delete();

        return response()->json([
            'success' => true,
            'message' => 'Client supprimé avec succès',
        ], 200);
    }
}
