@extends('layouts.app')

@section('content')
    <div class="container my-5">
    <h2 class="text-center mb-4 text-orange">Admin Panel - Manage Entries</h2>
    
    {{-- Succes Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Error Message --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card mb-4 shadow">
        <div class="card-header bg-orange text-white">
            <h5 class="mb-0">{{ $editEntry ? 'Edit Entry #' . $editEntry->entry_id : 'Add New Entry' }}</h5>
        </div>
        <div class="card-body">
            {{-- Form Logika: Jika ada $editEntry, ke route update. Jika tidak, ke route store --}}
            <form method="POST" action="{{ $editEntry ? route('entries.update', $editEntry->entry_id) : route('entries.create') }}" id="entryForm">
                @csrf
                @if($editEntry)
                    @method('POST')
                @endif
                
                {{-- Baris 1: Sanskrit HK, Devanagari, IAST --}}
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Sanskrit HK Word <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="sanskrit_HK_word" 
                               value="{{ old('sanskrit_HK_word', $editEntry->sanskrit_HK_word ?? '') }}" required>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Devanagari Word</label>
                        <input type="text" class="form-control sanskrit-text" name="devanagari_word" 
                               value="{{ old('devanagari_word', $editEntry->devanagari_word ?? '') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Sanskrit IAST Word <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="sanskrit_iast_word" 
                               value="{{ old('sanskrit_iast_word', $editEntry->sanskrit_iast_word ?? '') }}" required>
                    </div>
                </div>
                
                {{-- Baris 2: English, Grammar, Additional Info --}}
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">English Word <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="english_word" 
                               value="{{ old('english_word', $editEntry->english_word ?? '') }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Sanskrit Grammar</label>
                        <input type="text" class="form-control" name="sanskrit_grammar" 
                               value="{{ old('sanskrit_grammar', $editEntry->sanskrit_grammar ?? '') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">English Additional Info</label>
                        <textarea class="form-control" name="english_additional_info" rows="1">{{ old('english_additional_info', $editEntry->english_additional_info ?? '') }}</textarea>
                    </div>
                </div>
                
                {{-- Tombol Aksi --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-orange">
                        {{ $editEntry ? '✓ Update Entry' : '+ Add Entry' }}
                    </button>
                    @if($editEntry)
                        <a href="{{ route('entries.index') }}" class="btn btn-secondary">Cancel Edit</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-light">
            <h5 class="mb-0">All Entries ({{ $entries->count() }})</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Sanskrit HK</th>
                            <th>English</th>
                            <th>Devanagari</th>
                            <th>IAST</th>
                            <th>Grammar</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($entries as $entry)
                            <tr>
                                <td>{{ $entry->entry_id }}</td>
                                <td class="fw-bold text-orange">{{ $entry->sanskrit_HK_word }}</td>
                                <td>{{ $entry->english_word }}</td>
                                <td class="sanskrit-text">{{ $entry->devanagari_word }}</td>
                                <td>{{ html_entity_decode($entry->sanskrit_iast_word) }}</td>
                                <td><span class="badge bg-secondary">{{ $entry->sanskrit_grammar }}</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('entries.index', ['edit' => $entry->entry_id]) }}" 
                                           class="btn btn-warning btn-sm text-white">
                                            Edit
                                        </a>
                                        
                                        <form action="{{ route('entries.destroy', $entry->entry_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this entry?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    No entries yet. Add your first entry above!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $entries->links() }}
            </div>
        </div>
    </div>
@endsection