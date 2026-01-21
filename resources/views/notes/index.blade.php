@extends('layouts.app')

@section('title', 'My Notes')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">My Notes</h5>
            <a href="{{ route('notes.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Create New Note
            </a>
        </div>
        <div class="card-body">
            @if($notes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Last Updated</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($notes as $note)
                                <tr>
                                    <td>
                                        <a href="{{ route('notes.show', $note) }}" class="text-decoration-none">
                                            {{ $note->title }}
                                        </a>
                                    </td>
                                    <td>{{ $note->updated_at->diffForHumans() }}</td>
                                    <td class="action-buttons">
                                        <a href="{{ route('notes.edit', $note) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <form action="{{ route('notes.destroy', $note) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this note?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <p class="text-muted">You don't have any notes yet.</p>
                    <a href="{{ route('notes.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Create Your First Note
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection