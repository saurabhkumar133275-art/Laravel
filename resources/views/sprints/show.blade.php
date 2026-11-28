@extends('layouts.app')

@section('title', $sprint->name)

@section('content')
    <div class="breadcrumb"><a href="{{ route('sprints.index') }}">Sprints</a><span>/</span><span>{{ $sprint->name }}</span></div>

    <section class="detail-heading">
        <div>
            <p class="eyebrow">SPRINT DETAILS</p>
            <h1>{{ $sprint->name }}</h1>
            <span class="status status-{{ $sprint->status }}">{{ ucfirst($sprint->status) }}</span>
        </div>
        <div class="detail-actions">
            <a class="button button-quiet" href="{{ route('sprints.index') }}">Back to Sprints</a>
            <a class="button button-primary" href="{{ route('sprints.edit', $sprint) }}">Edit Sprint</a>
            <form action="{{ route('sprints.destroy', $sprint) }}" method="POST" onsubmit="return confirm('Delete {{ $sprint->name }}? This action cannot be undone.')">
                @csrf
                @method('DELETE')
                <button class="button button-danger" type="submit">Delete</button>
            </form>
        </div>
    </section>

    <section class="panel detail-panel">
        <div class="detail-block">
            <span class="detail-label">SPRINT GOAL</span>
            <p class="detail-goal">{{ $sprint->goal ?: 'No goal has been set for this sprint.' }}</p>
        </div>

        <div class="detail-grid">
            <div class="detail-block">
                <span class="detail-label">START DATE</span>
                <strong>{{ $sprint->starts_on->format('F j, Y') }}</strong>
            </div>

            <div class="detail-block">
                <span class="detail-label">END DATE</span>
                <strong>{{ $sprint->ends_on->format('F j, Y') }}</strong>
            </div>
        </div>

        <div class="detail-meta">
            Created {{ $sprint->created_at->format('F j, Y') }} · Last updated {{ $sprint->updated_at->diffForHumans() }}
        </div>
    </section>
@endsection
