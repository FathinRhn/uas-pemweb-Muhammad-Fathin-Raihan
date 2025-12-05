@extends('layouts.app')

@section('content')
<section class="text-center mb-5">
    <h1 class="display-4 mb-4">Search Vocabulary</h1>

    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Search Form --}}
            <form method="GET" action="{{ route('search.portal') }}" class="mb-4">
                <div class="input-group input-group-lg search-box">
                    <input 
                        type="text" 
                        name="search" 
                        class="form-control"
                        placeholder="Search Sanskrit - English"
                        value="{{ request('search') }}"
                    >

                    <button class="btn btn-orange" type="submit">Search</button>
                </div>
            </form>

        </div>
    </div>
</section>

{{-- Search Results --}}
<section class="row justify-content-center mb-5">
    <div class="col-md-10">

        <h3 class="text-center text-orange mb-4">Search Results</h3>

        {{-- Cologne Dictionary Result --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0 text-orange">Cologne Digital Sanskrit Dictionaries</h5>
            </div>
            <div class="card-body">

                @if(isset($sansLexResult) && !$sansLexResult['definitions'] == '')

                    {{-- No results --}}
                    @if(!$sansLexResult)
                        <p class="text-muted">No results found.</p>

                    {{-- Has results --}}
                    @else
                        <h4 class="text-orange">{{ $sansLexResult['word'] }}</h4>

                        <div class="mt-3 mb-3">
                            @foreach($sansLexResult['definitions'] as $d)
                                <p class="mb-2">{{ $d }}</p>
                            @endforeach
                        </div>
                        <small class="text-muted">
                            Source: Source: <a href="{{ $sansLexResult['source_url'] }}" target="_blank" class="text-orange">Cologne Digital Sanskrit Dictionaries </a>
                        </small>
                    @endif

                @else
                    <p class="text-muted">No results found.</p>
                @endif

            </div>
        </div>

        {{-- LearnSanskrit Result --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0 text-orange">learnsanskrit.cc</h5>
            </div>
            <div class="card-body">

                @if($learnSansResult && $learnSansResult['values'] != null)

                    @foreach ($learnSansResult['values'] as $item)
                        <div class="mb-3">
                            <strong class="text-orange">{{ $item['sk_word'] }}</strong>
                            <p>{{ $item['en_word'] }}</p>   
                        </div>
                    @endforeach

                    <small class="text-muted">
                        Source: <a href="{{ $learnSansResult['source_url'] }}" target="_blank" class="text-orange"> learnsanskrit.cc </a>
                    </small>

                @else
                    <p class="text-muted">No results found.</p>
                @endif

            </div>
        </div>

        {{-- Sealang Java Result --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0 text-orange">Sealang Java Dictionary</h5>
            </div>
            <div class="card-body">
                
                @if(isset($sealangResult) && count($sealangResult) > 0)
                    
                    @foreach($sealangResult as $item)
                        <div class="mb-3 pb-2 border-bottom">
                            <h5 class="text-orange font-weight-bold">{{ $item['word'] }}</h5>
                            
                            {{-- Menampilkan Definisi Bahasa Inggris --}}
                            <p class="mb-1 text-dark">{{ $item['definition'] }}</p>
                        </div>
                    @endforeach

                    <div class="mt-3">
                        <small class="text-muted">
                            Source: <a href="{{ $sealangResult[0]['original_link'] }}" target="_blank" class="text-orange">Sealang Library Javanese Dictionary</a>
                        </small>
                    </div>

                @else
                    @if(request()->filled('search'))
                        <p class="text-muted">No Javanese definition found for "{{ request('search') }}".</p>
                    @else
                        <p class="text-muted">Enter a word to search.</p>
                    @endif
                @endif

            </div>
        </div>

        {{-- Sealang Ojed Result --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0 text-orange">Sealang Old Javanese-English Dictionary (OJED)</h5>
            </div>
            <div class="card-body">
                
                @if(isset($sealangOjedResult) && count($sealangOjedResult) > 0)
                    
                    @foreach($sealangOjedResult as $ojedItem)
                        <div class="mb-3 pb-2 border-bottom">
                            <h5 class="text-orange font-weight-bold">{{ $ojedItem['word'] }}</h5>
                            
                            <div class="text-dark mb-2">
                                {!! $ojedItem['definition'] !!}
                            </div>
                        </div>
                    @endforeach

                    <div class="mt-3">
                        <small class="text-muted">
                            Source: <a href="http://sealang.net/ojed/" target="_blank" class="text-orange">Sealang Library Old Javanese Dictionary</a>
                        </small>
                    </div>

                @else
                    @if(request()->filled('search'))
                        <p class="text-muted">No Old Javanese definition found for "{{ request('search') }}".</p>
                    @else
                        <p class="text-muted">Enter a word to search.</p>
                    @endif
                @endif

            </div>
        </div>

    </div>
</section>
@endsection

@section('scripts')
    <script src="{{ asset('js/script.js') }}"></script>
@endsection
