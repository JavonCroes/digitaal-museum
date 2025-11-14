<?php

namespace App\Http\Controllers;

use App\Models\AiChat;
use App\Models\Exposition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIController extends Controller
{
    public function ask(Request $request)
    {
        $data = $request->validate([
            'exposition_id' => ['required', 'integer', 'exists:expositions,id'],
            'question' => ['required', 'string', 'max:1000'],
        ]);

        $exposition = Exposition::findOrFail($data['exposition_id']);

        $apiKey = env('OPENAI_API_KEY');
        if (!$apiKey) {
            return response()->json([
                'error' => 'OpenAI API-sleutel ontbreekt. Stel OPENAI_API_KEY in je .env in.'
            ], 500);
        }

        $model = env('OPENAI_MODEL', 'gpt-4o-mini');
        Log::info('AI-Gids: inkomende vraag', [
            'exposition_id' => $exposition->id,
            'model' => $model,
        ]);

        $systemPrompt = sprintf(
            "Je bent de AI‑Gids van het Digitaal Museum voor de expositie '%s'.\n" .
            "Antwoord uitsluitend over deze expositie. Als de vraag niet over dit onderwerp gaat, zeg dan kort dat je alleen vragen over '%s' kunt beantwoorden.\n" .
            "Houd antwoorden beknopt (3–5 zinnen), in duidelijk Nederlands.\n\n" .
            "Context (samenvatting van de expositie):\n%s",
            $exposition->title,
            $exposition->title,
            (string) $exposition->description
        );

        try {
            $client = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ]);

            $verify = filter_var(env('OPENAI_VERIFY_SSL', true), FILTER_VALIDATE_BOOLEAN);
            if (!$verify) {
                $client = $client->withoutVerifying();
                Log::warning('AI-Gids: SSL-verificatie uitgeschakeld voor OpenAI-call (OPENAI_VERIFY_SSL=false)');
            }

            $response = $client->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'temperature' => 0.3,
                'max_tokens' => 350,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => (string) $data['question']],
                ],
            ]);

            if (!$response->ok()) {
                Log::error('AI-Gids: OpenAI antwoordde niet OK', [
                    'status' => $response->status(),
                    'body' => mb_substr($response->body(), 0, 600),
                ]);
                return response()->json([
                    'error' => 'AI-service is momenteel niet beschikbaar (' . $response->status() . ').'
                ], 502);
            }

            $json = $response->json();
            $answer = trim($json['choices'][0]['message']['content'] ?? '');
            if ($answer === '') {
                return response()->json([
                    'error' => 'Er kwam geen geldig antwoord terug van de AI.'
                ], 502);
            }

            AiChat::create([
                'exposition_id' => $exposition->id,
                'question' => $data['question'],
                'answer' => $answer,
            ]);

            return response()->json([
                'answer' => $answer,
            ]);
        } catch (\Throwable $e) {
            Log::error('AI-Gids: uitzonderingsfout bij OpenAI-call', [
                'message' => $e->getMessage(),
            ]);
            return response()->json([
                'error' => 'Er ging iets mis bij het opvragen van het AI-antwoord.'
            ], 500);
        }
    }
}
