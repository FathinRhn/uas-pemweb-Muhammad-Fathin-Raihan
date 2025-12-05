<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

use DOMDocument;
use DOMXPath;

class LearnSanskritService
{
    public function getTranslation($word)
    {
        $url = "https://www.learnsanskrit.cc/getdata/word/gettranslation";
        $originalUrl = "https://www.learnsanskrit.cc/translate?search=" . $word . "&dir=se";
        $response = Http::withoutVerifying()->get($url, [
            'word' => $word,
            'direction' => 'se'
        ]);

        if ($response->failed()) {
            return null;
        }

        $data = $response->json();

        $values = $data['values'] ?? [];

        $filtered = collect($values)->take(2)->values()->toArray();

        return [
            'error'      => $data['error'] ?? true,
            'word'       => $data['word'] ?? null,
            'direction'  => $data['direction'] ?? null,
            'values'     => $filtered,
            'source_url' => $originalUrl
        ];
    }
}
