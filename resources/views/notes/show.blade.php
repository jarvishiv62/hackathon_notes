@extends('layouts.app')

@section('title', $note->title)

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ $note->title }}</h5>
            <div class="action-buttons">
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
            </div>
        </div>
        <div class="card-body">
            <div class="note-content mb-4">
                {!! nl2br(e($note->content)) !!}
            </div>
            <div class="text-muted small">
                <div>Created: {{ $note->created_at->format('M d, Y \a\t h:i A') }}</div>
                <div>Last updated: {{ $note->updated_at->diffForHumans() }}</div>
            </div>
        </div>
        <div class="card-footer bg-transparent">
            <a href="{{ route('notes.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Notes
            </a>
        </div>
    </div>
@endsection