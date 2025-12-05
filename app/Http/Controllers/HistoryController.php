<?php

namespace App\Http\Controllers;

use App\Models\SearchHistory;
use App\Models\Entry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class HistoryController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $userId = Auth::id();

            $history = SearchHistory::with('entry')
                        ->where('user_id', $userId)
                        ->orderByDesc('search_time')
                        ->get();
        }else {
            $historyIds = json_decode(Cookie::get('guest_history'), true) ?? [];
            
            if (count($historyIds) > 0) {

                $history = Entry::whereIn('entry_id', $historyIds)->get();

                $history = $history->sortBy(function($model) use ($historyIds) {
                    return array_search($model->entry_id, $historyIds);
                });
            } else {
                $history = collect([]);
            }
        }

        return view('history', compact('history'));
    }
}
