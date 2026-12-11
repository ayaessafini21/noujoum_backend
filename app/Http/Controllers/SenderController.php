<?php

namespace App\Http\Controllers;

use App\Models\Sender;
use App\Models\Personne;
use Illuminate\Http\Request;
use App\Http\Requests\MessagePostRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessageReceived;
use Throwable;

class SenderController extends Controller
{
    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(MessagePostRequest $request): JsonResponse
    {
        $data = $request->validated();

        // 1. CLOUDFLARE TURNSTILE VERIFICATION

        try {
            $response = Http::asForm()
                ->timeout(10)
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

        if (! $response->successful()) {
            return response()->json([
                'success' => false,
                'message' => 'Vérification indisponible, réessayez plus tard.',
            ], 503);
        }

        if (! $response->json('success')) {
            Log::warning('Turnstile verification failed', [
                'error_codes' => $response->json('error-codes'),
                'hostname' => $response->json('hostname'),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Vérification anti-spam échouée.',
            ], 403);
        }

        // 2. DATABASE TRANSACTION

        try {
            $sender = DB::transaction(function () use ($data) {

                // Normalize the email address
                $email = trim($data['email']);
                $position = strrpos($email, '@');
                $email = substr($email, 0, $position)
                    . '@'
                    . strtolower(substr($email, $position + 1));

                // Retrieve or create the person
                $personne = Personne::firstOrCreate(
                    [
                        'email' => $email,
                    ],
                    [
                        'full_name' => trim($data['fullname']),
                    ]
                );

                // Create a new contact message
                $sender = Sender::create([
                    'personne_id' => $personne->id,
                    'category' => $data['category'],
                    'other_profile' => $data['category'] === 'Autre'
                        ? $data['otherProfile']
                        : null,
                    'subject' => $data['subject'],
                    'message' => $data['message'],
                ]);

                // Create the corresponding category
                match ($data['category']) {
                    'Bénéficiaire' => $sender->beneficiaire()->create([]),
                    'Partenaire'   => $sender->partenaire()->create([]),
                    'Bénévole'     => $sender->benevole()->create([]),
                    'Journaliste'  => $sender->journaliste()->create([]),
                    'Autre'        => null,
                };

                return $sender->load('personne');
            });

        } catch (Throwable $e) {
            Log::error('Échec enregistrement message contact', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue. Veuillez réessayer.',
            ], 500);
        }

        // 3. SMTP EMAIL

        try {
            Mail::to(config('mail.from.address'))
                ->send(new ContactMessageReceived($sender));

        } catch (Throwable $e) {
            Log::error('Échec envoi mail contact', [
                'sender_id' => $sender->id,
                'error' => $e->getMessage(),
            ]);
        }

        // 4. SUCCESS RESPONSE

        return response()->json([
            'success' => true,
            'message' => 'Message envoyé avec succès.',
        ], 201);
    }

    public function show(Sender $sender)
    {
        //
    }

    public function edit(Sender $sender)
    {
        //
    }

    public function update(Request $request, Sender $sender)
    {
        //
    }

    public function destroy(Sender $sender)
    {
        //
    }
}