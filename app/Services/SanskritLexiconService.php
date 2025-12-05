<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;

class SanskritLexiconService
{
    private $baseUrl = "https://www.sanskrit-lexicon.uni-koeln.de/scans/WILScan/2020/web/webtc/getword.php";
    private $originalUrl = "https://www.sanskrit-lexicon.uni-koeln.de/scans/WILScan/2020/web/webtc/indexcaller.php";

    public function search($word, $filter = 'roman', $accent = 'no', $transLit = 'hk')
    {
        $params = http_build_query([
            'key'      => $word,
            'filter'   => $filter,
            'accent'   => $accent,
            'transLit' => $transLit
        ]);

        $html = @file_get_contents("$this->baseUrl?$params");
        
        if (!$html) return null;

        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML($html);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);

        $wordNode = $xpath->query("//h1//span[@class='sdata']")->item(0);
        $foundWord = $wordNode ? trim($wordNode->textContent) : null;

        $definitionNodes = $xpath->query("//div[@style='padding-left:0.1em;']");
        $definitions = [];

        foreach ($definitionNodes as $node) {
            $definitions[] = trim($node->textContent);
        }
        
        return [
            'search'     => $word,
            'word'       => $foundWord,
            'definitions'=> $definitions,
            'source_url' => "$this->originalUrl?$params"
        ];
    }
}
