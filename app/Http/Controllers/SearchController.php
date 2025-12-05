<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SanskritLexiconService;
use App\Services\LearnSanskritService;
use App\Services\SealangJavaService;
use App\Services\SealangOjedService;

class SearchController extends Controller
{
    protected $sansLexApi;
    protected $learnSansApi;
    protected $sealangApi;
    protected $sealangOjedApi;

    public function __construct(SanskritLexiconService $sansLexApi, LearnSanskritService $learnSansApi, SealangJavaService $sealangApi, SealangOjedService $sealangOjedApi)
    {
        $this->sansLexApi = $sansLexApi;
        $this->learnSansApi = $learnSansApi;
        $this->sealangApi = $sealangApi;
        $this->sealangOjedApi = $sealangOjedApi;
    }

    public function index(Request $request){
        $sansLexResult = null;
        $learnSansResult = null;
        $sealangResult = null;
        $sealangOjedResult = null;

        if ($request->filled('search')) {

            $word = $request->search;

            $transLit = $request->mode === 'english' ? 'roman' : 'hk';

            $sansLexResult = $this->sansLexApi->search($word, 'roman', 'no', $transLit);
            $learnSansResult = $this->learnSansApi->getTranslation($word);
            $sealangResult = $this->sealangApi->search($word);
            $sealangOjedResult = $this->sealangOjedApi->search($word);
        }

        return view('search',[
            'sansLexResult' => $sansLexResult,
            'learnSansResult' => $learnSansResult,
            'sealangResult' => $sealangResult,
            'sealangOjedResult' => $sealangOjedResult
        ]);
    }
}
