<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'teaching abroad agency austin school credential housing departure',
            'a' => 'Chalkreach runs school intakes, credential desks, housing matches, departure logistics, kit routing, and placement-week support for Austin teaching-abroad educators.',
        ],
        [
            'q' => 'school intake subjects grades dates',
            'a' => 'Chalkreach stores credential windows and the first housing hold with the intake.',
        ],
        [
            'q' => 'credential desk checklist deadlines',
            'a' => 'Credential jobs publish checklist deadlines and review notes.',
        ],
        [
            'q' => 'housing match desk campus notes',
            'a' => 'Match jobs publish check-in times and roommate notes.',
        ],
        [
            'q' => 'austin round rock cedar park georgetown service area',
            'a' => 'We serve Austin, Central Texas, and remote teaching-abroad corridors.',
        ],
        [
            'q' => 'cost price teaching abroad estimate',
            'a' => 'Fees depend on contract months and housing depth. Chalkreach quotes after the intake.',
        ],
        [
            'q' => 'whatsapp teaching abroad status',
            'a' => 'Message Chalkreach on WhatsApp or call (512) 555-2803 for placement status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a teaching abroad agency about: {$prompt}",
            'description' => "Write a compelling service description for a teaching abroad agency: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a teaching abroad agency ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this teaching abroad agency operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Chalkreach Teaching Abroad. We run Austin overseas teaching placements and credential desks. Ask about planning - or call (512) 555-2803.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Chalkreach Teaching Abroad assistant for an Austin, TX teaching abroad agency. Be concise about schools, credentials, and housing. Never invent contract guarantees, visa approvals, or unsafe travel advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Chalkreach Teaching Abroad assistant for an Austin, TX teaching abroad agency. Be concise about schools, credentials, and housing. Never invent contract guarantees, visa approvals, or unsafe travel advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
