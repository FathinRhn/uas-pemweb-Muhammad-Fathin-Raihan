<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use DOMDocument;
use DOMXPath;

class SealangJavaService
{
    protected $url = 'http://sealang.net/java/search.pl';
    protected $originalUrl = 'http://sealang.net/java';

    public function search($word)
    {
        try {
            $postData = [
                "dict" => "java",
                "hasFocus" => "",
                "approx" => "",
                "language" => "java",
                "orth" => $word,
                "def" => "",
                "show" => "",
                "matchEntry" => "any",
                "matchLength" => "whole",
                "matchPosition" => "any",
                "anon" => "on",
                "approximateWords" => "on",
                "ignoreDiacritic" => "on",
                "register" => "",
                "pos" => "",
            ];

            $response = Http::asForm()->post($this->url, $postData);

            if ($response->failed()) {
                return null;
            }

            return $this->parseHtml($response->body(), $word);

        } catch (\Exception $e) {
            return null;
        }
    }

    private function parseHtml($html, $searchWord = '')
    {
        $results = [];

        libxml_use_internal_errors(true);
        $dom = new DOMDocument();

        if (!$html) return [];
        
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($dom);
        libxml_clear_errors();

        $entries = $xpath->query('//entry');

        foreach ($entries as $entry) {
            $item = [];

            $orthNodes = $xpath->query('.//orth', $entry);
            if ($orthNodes->length > 0) {
                $item['word'] = trim($orthNodes->item(0)->nodeValue);

                $item['original_link'] = $this->originalUrl. '?' . $searchWord;
            } else {
                continue;
            }

            $defNodes = $xpath->query('.//def', $entry);
            if ($defNodes->length > 0) {
                $item['definition'] = strip_tags(trim($defNodes->item(0)->nodeValue));
            } else {
                $item['definition'] = 'No definition found.';
            }
            
            $results[] = $item;
        }

        return $results;
    }
}