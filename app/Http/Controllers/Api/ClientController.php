<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\JsonResponse;

class ClientController extends Controller
{
    /**
     * Get all active clients.
     */
    public function index(): JsonResponse
    {
        $clients = Client::query()
            ->where('is_active', true)
            ->select('id', 'email')
            ->orderBy('email')
            ->get();

        return response()->json($clients);
    }

    /**
     * Get websites for selected client.
     */
    public function websites(Client $client): JsonResponse
    {
        $websites = $client->websites()
            ->where('is_active', true)
            ->select('id', 'url')
            ->orderBy('url')
            ->get();

        return response()->json($websites);
    }
}
