<?php

namespace App\Http\Controllers;

use App\Models\Sender;
use Illuminate\Http\Request;
use App\Http\Requests\MessagePostRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\ConnectionException;


class SenderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MessagePostRequest $request): JsonResponse
    {
        $data = $request->validated();
        try {
            $response = Http::asForm()
                ->timeout(5)
                ->post(config('services.cloudflare_turnstile.url'), [
                    'secret'   => config('services.cloudflare_turnstile.secret_key'),
                    'response' => $request->input('turnstile_token'),
                    'remoteip' => $request->ip(),
                ]);
        } catch (ConnectionException $e) {
            Log::error('Turnstile unreachable: '.$e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Vérification indisponible, réessayez plus tard.',
            ], 503);
        }

        if (! $response->json('success')) {
            return response()->json([
                'success' => false,
                'message' => 'Vérification anti-spam échouée.',
            ], 403);
        }
        Sender::create([
            'full_name' => $data['fullname'],
            'email'     => $data['email'],
            'subject'   => $data['subject'],
            'message'   => $data['message'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Message envoyé avec succès.',
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Sender $sender)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sender $sender)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sender $sender)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sender $sender)
    {
        //
    }
}
