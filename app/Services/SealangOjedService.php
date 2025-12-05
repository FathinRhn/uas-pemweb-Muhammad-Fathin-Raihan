<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use DOMDocument;
use DOMXPath;

class SealangOjedService
{
    protected $baseUrl = 'http://sealang.net/ojed/search.pl';

    public function search($word)
    {
        try {
            $response = Http::get($this->baseUrl, [
                'service' => 'dictionary',
                'form'    => 'short',
                'query'   => $word,
                'formButton' => 'on',
            ]);

            if ($response->failed()) {
                return [];
            }

            return $this->parseHtml($response->body());

        } catch (\Exception $e) {
            return [];
        }
    }

    private function parseHtml($html)
    {
        $results = [];

        libxml_use_internal_errors(true);

        $dom = new DOMDocument();
        if (!$html) return [];

        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($dom);

        $preTags = $xpath->query('//pre');

        if ($preTags->length > 0) {
            $preContent = $preTags->item(0);
            
            $innerHTML = '';
            foreach ($preContent->childNodes as $child) {
                $innerHTML .= $preContent->ownerDocument->saveHTML($child);
            }

            $lines = explode("\n", $innerHTML);

            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) continue;

                if (preg_match('/(?:^\d+\s*:\s*)?<b><span[^>]*color:blue[^>]*>(.*?)<\/span><\/b>(.*)/i', $line, $matches)) {
                    
                    $wordFound = trim($matches[1]);
                    $definitionHtml = trim($matches[2]);


                    $results[] = [
                        'word' => $wordFound,
                        'definition' => $definitionHtml,
                    ];
                }
            }
        }

        libxml_clear_errors();
        return $results;
    }
}