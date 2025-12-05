<?php

namespace App\Http\Controllers;

use App\Models\Entry;
use App\Models\SearchHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class EntryController extends Controller
{
    public function index(Request $request)
    {
        $query = Entry::query();
        $entry = null;
        
        if ($request->search) {
            $search = $request->search;

            if ($request->mode == 'sanskrit') {
                $query->where('devanagari_word', 'like', "$search%");
            } elseif ($request->mode == 'english') {
                $query->where('english_word', 'like', "$search%");
            } else {
                $query->where('devanagari_word', 'like', "$search%")
                      ->orWhere('english_word', 'like', "$search%");
            }

            $entry = $query->first();

            if($entry){
                if (Auth::check()) {
                    SearchHistory::create([
                        'user_id'    => Auth::id(),
                        'entry_id'   => $entry->entry_id,
                        'search_time'=> now(),
                    ]);
                } else{
                    $this->saveToCookieHistory($entry->entry_id);
                }
                
            }

        } else {
            $query = Entry::inRandomOrder()->limit(5);
        }

        $results = $query->get();

        return view('home', compact('results'));
    }

    //Helper Function
    private function saveToCookieHistory($entryId)
    {
        //Set waktu simpan cookie
        $minutes = 1440; // Selama 1 hari

        $history = json_decode(Cookie::get('guest_history'), true) ?? [];

        $history = array_diff($history, [$entryId]);

        array_unshift($history, $entryId);

        $history = array_slice($history, 0, 10);

        Cookie::queue('guest_history', json_encode($history), $minutes);
    }
}