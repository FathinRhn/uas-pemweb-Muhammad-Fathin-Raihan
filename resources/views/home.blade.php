@extends('layouts.app')

@section('content')
    <section class="text-center mb-5">
        <h1 class="display-4 mb-4">Search Vocabulary</h1>

        <div class="row justify-content-center">
            <div class="col-md-8">

                {{-- Search Form --}}
                <form method="GET" action="{{ route('home') }}" class="mb-4">
                    <div class="input-group input-group-lg search-box">
                        <input type="text" 
                               name="search" 
                               class="form-control" 
                               placeholder="Search Sanskrit - English"
                               value="{{ request('search') }}">

                        <select name="mode" class="form-select" style="max-width: 185px;">
                            <option value="auto">Automatically</option>
                            <option value="sanskrit" @selected(request('mode')=='sanskrit')>Sanskrit to English</option>
                            <option value="english" @selected(request('mode')=='english')>English to Sanskrit</option>
                        </select>

                        <button class="btn btn-orange" type="submit">Search</button>
                    </div>
                </form>

                {{-- Transliteration Options --}}
                <div class="card mx-5 transliteration-card">
                    <div class="card-body">
                        <h6 class="text-muted mb-3">Output Transliterations:</h6>

                        <div class="form-check">
                            <input class="form-check-input"
                                type="radio"
                                name="transType"
                                id="iast"
                                value="iast"
                                {{ old('transType') == 'iast' ? 'checked' : '' }}>
                            <label class="form-check-label" for="iast">IAST (Diacritics)</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                type="radio"
                                name="transType"
                                id="hk"
                                value="hk"
                                {{ old('transType', 'hk') == 'hk' ? 'checked' : '' }}>
                            <label class="form-check-label" for="hk">Harvard-Kyoto (ASCII)</label>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Search Results --}}
    <section class="row justify-content-center">
        <div class="col-md-10">
            <div class="results-card">

                <h5 class="text-center text-orange mb-4">
                    <p>Search Result</p>
                </h5>

                <div class="table-responsive">

                    <table class="table table-hover autoscale-table">
                        <thead class="table-light">
                            <tr>
                                <th>Devanagari</th>
                                <th> </th>
                                <th>Transliteration</th>
                                <th>Meaning</th>
                            </tr>
                        </thead>

                        <tbody id="resultsTable">
                            @forelse ($results as $item)
                                <tr>
                                    <td class="text-orange">{{ $item->devanagari_word }}</td>
                                    <td class="text-orange">{{ $item->sanskrit_grammar}}</td>
                                    <td data-iast="{{ html_entity_decode($item->sanskrit_iast_word) }}"
                                        data-hk="{{$item->sanskrit_HK_word}}">
                                        {{$item->sanskrit_HK_word}}
                                    </td>
                                    <td>
                                        {{ $item->english_word }}
                                        <span class="eng-add">
                                            @if ($item->english_additional_info !== '')
                                                [{{ $item->english_additional_info }}]
                                            @endif
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No results</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>

                </div>

            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="{{ asset('js/script.js') }}"></script>
@endsection