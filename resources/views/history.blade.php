@extends('layouts.app')

@section('content')
<div class="container my-5">

    {{-- Title --}}
    <h2 class="text-center mb-4 text-orange">Your Search History</h2>

    {{-- Back Button --}}
    <div class="text-center mb-3">
        <a href="{{ route('home') }}" class="btn btn-outline-orange">
            ← Back to Search
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body p-0">

            @if ($history->isEmpty())
                <p class="text-center py-4 text-muted">No search history yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date/Time</th>
                                <th>Devanagari</th>
                                <th>Transliteration</th>
                                <th>English</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($history as $item)
                                @php
                                    if (isset($item->entry)) {      // User Login
                                        $entryData = $item->entry;
                                        $timeData  = $item->search_time;
                                    } else {                        // User Guest
                                        $entryData = $item;
                                        $timeData  = null;
                                    }
                                @endphp

                                <tr>
                                    <td>
                                        @if($timeData)
                                            {{ date('d M Y H:i', strtotime($timeData)) }}
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>

                                    <td class="sanskrit-text text-orange">
                                        {{ $entryData->devanagari_word }}
                                    </td>

                                    <td class="trans-text">
                                        {{ $entryData->sanskrit_HK_word }}
                                    </td>

                                    <td>
                                        {{ $entryData->english_word }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </div>

</div>
@endsection