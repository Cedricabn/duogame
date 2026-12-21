<?php

namespace App\Http\Controllers;

use App\Models\DuoSession;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DuoSessionController extends Controller
{
    // GET /api/session/{code}
    public function show(string $code): JsonResponse
    {
        $session = DuoSession::find(strtoupper($code));

        if (!$session) {
            return response()->json(['error' => 'session introuvable'], 404);
        }

        return response()->json($session);
    }

    // POST /api/session
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code'    => ['required', 'string', 'max:6'],
            'nameA'   => ['required', 'string', 'max:32'],
            'nameB'   => [
                'required',
                'string',
                'max:32',
                function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                    $nameA = $request->input('nameA');
                    if (is_string($nameA) && is_string($value)
                        && trim($nameA) !== ''
                        && mb_strtolower(trim($value)) === mb_strtolower(trim($nameA))) {
                        $fail('Les deux pseudos doivent être différents pour distinguer les joueurs.');
                    }
                },
            ],
            'pinA' => ['required', 'digits:6', 'confirmed'],
            'pinA_confirmation' => ['required', 'digits:6'],
            'answers' => ['nullable', 'array'],
            'questions' => [
                'nullable',
                'array',
                'max:90',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value !== null && !in_array(count($value), [30, 45, 60, 90], true)) {
                        $fail('Le nombre de questions doit être de 30, 45, 60 ou 90.');
                    }
                },
            ],
            'questions.*.theme' => ['required_with:questions', 'string', 'max:32'],
            'questions.*.label' => ['required_with:questions', 'string', 'max:80'],
            'questions.*.tagClass' => ['nullable', 'string', 'max:32'],
            'questions.*.text' => ['required_with:questions', 'string', 'max:1000'],
            'idx'     => ['nullable', 'integer', 'min:0'],
            'game'    => ['nullable', 'array'], // <-- AJOUTÉ : sans ça, l'état du jeu (dés, choix...) était jeté silencieusement
            'ttt'     => ['nullable', 'array'],
            'chat'    => ['nullable', 'array'],
        ]);

        $code = strtoupper($data['code']);

        $session = DuoSession::updateOrCreate(
            ['code' => $code],
            [
                'name_a'  => $data['nameA']   ?? null,
                'name_b'  => $data['nameB']   ?? null,
                'pin_a_hash' => Hash::make($data['pinA']),
                'pin_b_hash' => null,
                'answers' => $data['answers'] ?? [],
                'questions' => $data['questions'] ?? null,
                'idx'     => $data['idx']     ?? 0,
                'game'    => $data['game']    ?? null,
                'ttt'     => $data['ttt']     ?? null,
                'chat'    => $data['chat']    ?? [],
            ]
        );

        return response()->json($session);
    }

    // POST /session/{code}/identify
    // Each player registers a PIN once, then uses it to recover their role.
    public function identify(Request $request, string $code): JsonResponse
    {
        $data = $request->validate([
            'role' => ['required', 'in:a,b'],
            'pin' => ['required', 'digits:6'],
            'pinConfirmation' => ['nullable', 'digits:6'],
        ]);

        $code = strtoupper($code);

        $identity = DB::transaction(function () use ($code, $data) {
            $session = DuoSession::where('code', $code)->lockForUpdate()->first();

            if (!$session) {
                abort(404, 'session introuvable');
            }

            $pinColumn = $data['role'] === 'a' ? 'pin_a_hash' : 'pin_b_hash';
            $pinHash = $session->{$pinColumn};

            if ($pinHash !== null) {
                if (!Hash::check($data['pin'], $pinHash)) {
                    abort(422, 'PIN incorrect.');
                }

                if (isset($data['pinConfirmation']) && $data['pinConfirmation'] !== $data['pin']) {
                    abort(422, 'La confirmation du PIN ne correspond pas.');
                }
            } else {
                if (($data['pinConfirmation'] ?? null) !== $data['pin']) {
                    abort(422, 'À la première connexion, confirme ton PIN à 6 chiffres.');
                }

                $session->{$pinColumn} = Hash::make($data['pin']);
                $session->save();
            }

            return [
                'role' => $data['role'],
                'name' => $data['role'] === 'a' ? $session->name_a : $session->name_b,
            ];
        });

        return response()->json($identity);
    }

    // POST /api/session/{code}/game
    // Fusionne un patch PARTIEL dans le champ "game", de façon atomique (verrou de ligne).
    // C'est ce qui évite que le lancer de dé de A et celui de B, faits en même temps,
    // ne s'écrasent l'un l'autre : chacun n'envoie QUE ce qu'il vient de changer,
    // et le serveur le fusionne avec le tout dernier état en base, pas avec une copie périmée.
    public function updateGame(Request $request, string $code): JsonResponse
    {
        $data = $request->validate([
            'patch' => ['required', 'array'],
        ]);

        $code = strtoupper($code);

        $session = DB::transaction(function () use ($code, $data) {
            $session = DuoSession::where('code', $code)->lockForUpdate()->first();

            if (!$session) {
                abort(404, 'session introuvable');
            }

            $game = $session->game ?? [];
            foreach ($data['patch'] as $key => $value) {
                if ($key === 'questionOrder' && !empty($game[$key])) {
                    continue;
                }

                $game[$key] = $value;
            }
            $session->game = $game;
            $session->save();

            return $session;
        });

        return response()->json($session);
    }

// Même logique que updateGame : patch partiel fusionné de façon atomique.
public function updateTtt(Request $request, string $code): JsonResponse
{
    $data = $request->validate([
        'patch' => ['required', 'array'],
    ]);

    $code = strtoupper($code);

    $session = DB::transaction(function () use ($code, $data) {
        $session = DuoSession::where('code', $code)->lockForUpdate()->first();

        if (!$session) {
            abort(404, 'session introuvable');
        }

        $session->ttt = array_merge($session->ttt ?? [], $data['patch']);
        $session->save();

        return $session;
    });

    return response()->json($session);
}

// POST /session/{code}/answers
// Fusionne UNE SEULE réponse (idx + a|b) dans le champ "answers", de façon atomique.
// Comme pour game/ttt : verrou de ligne + on ne merge que la clé modifiée,
// jamais tout le sous-tableau {a, b}, sinon on écraserait la réponse de l'autre
// si elle vient d'être enregistrée entre le chargement et l'écriture.
public function updateAnswer(Request $request, string $code): JsonResponse
{
    $data = $request->validate([
        'idx'   => ['required', 'integer', 'min:0'],
        'key'   => ['required', 'in:a,b'],
        'value' => ['required', 'string', 'max:5000'],
    ]);

    $code = strtoupper($code);

    $session = DB::transaction(function () use ($code, $data) {
        $session = DuoSession::where('code', $code)->lockForUpdate()->first();

        if (!$session) {
            abort(404, 'session introuvable');
        }

        $answers = $session->answers ?? [];
        $idx = (string) $data['idx']; // clé en string : évite tout réindexage par PHP/JSON

        if (!isset($answers[$idx]) || !is_array($answers[$idx])) {
            $answers[$idx] = ['a' => '', 'b' => ''];
        }

        $answers[$idx][$data['key']] = $data['value'];

        $session->answers = $answers;
        $session->save();

        return $session;
    });

    return response()->json($session);
}

    // POST /session/{code}/chat — ajoute un message (append atomique).
    public function appendChat(Request $request, string $code): JsonResponse
    {
        $data = $request->validate([
            'from' => ['required', 'in:a,b'],
            'text' => ['required', 'string', 'max:2000'],
        ]);

        $code = strtoupper($code);

        $session = DB::transaction(function () use ($code, $data) {
            $session = DuoSession::where('code', $code)->lockForUpdate()->first();

            if (!$session) {
                abort(404, 'session introuvable');
            }

            $chat = $session->chat ?? [];
            $chat[] = [
                'id'   => uniqid('', true),
                'from' => $data['from'],
                'text' => trim($data['text']),
                'at'   => now()->toIso8601String(),
            ];

            if (count($chat) > 400) {
                $chat = array_slice($chat, -400);
            }

            $session->chat = $chat;
            $session->save();

            return $session;
        });

        return response()->json($session);
    }
}