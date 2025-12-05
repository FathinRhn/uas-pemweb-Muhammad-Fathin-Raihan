<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entry;

class EntryCRUDController extends Controller
{
    public function index(Request $request)
    {
        $entries = Entry::orderBy('entry_id', 'asc')->paginate(10);;

        $editEntry = null;
        if ($request->has('edit')) {
            $editEntry = Entry::find($request->edit);
        }

        return view('admin.entry', compact('entries', 'editEntry'));
    }

    public function create(Request $request)
    {
        $request->validate([
        'sanskrit_HK_word'        => 'required|string|max:255',
        'english_word'            => 'required|string|max:255',
        'sanskrit_iast_word'      => 'required|string|max:255',
        'devanagari_word'         => 'required|string|max:255',
        'sanskrit_grammar'        => 'nullable|string|max:100',
        'english_additional_info' => 'nullable|string',
        ]);

        Entry::create($request->all());

        return redirect()->route('entries.index')->with('success', 'Entry created successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
        'sanskrit_HK_word'        => 'required|string|max:255',
        'english_word'            => 'required|string|max:255',
        'sanskrit_iast_word'      => 'required|string|max:255',
        'devanagari_word'         => 'required|string|max:255',
        'sanskrit_grammar'        => 'nullable|string|max:100',
        'english_additional_info' => 'nullable|string',
        ]);

        $entry = Entry::findOrFail($id);
        $entry->update($request->all());

        return redirect()->route('entries.index')->with('success', 'Entry updated successfully!');
    }

    public function destroy($id)
    {
        Entry::destroy($id);
        return redirect()->route('entries.index')->with('success', 'Entry deleted successfully!');
    }
}
