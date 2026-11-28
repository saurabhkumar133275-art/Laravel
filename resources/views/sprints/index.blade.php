@extends('layouts.app')

@section('title', 'All Sprints')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">TEAM OPERATIONS</p>
            <h1>All Sprints</h1>
            <p class="page-description">Keep delivery on track, one sprint at a time.</p>
        </div>
        <a class="button button-primary" href="{{ route('sprints.create') }}">＋ Create New Sprint</a>
    </section>

    <section class="toolbar">
        <form class="filter-form" method="GET" action="{{ route('sprints.index') }}">
            <label class="search-box" for="sprint-search">
                <span>⌕</span>
                <input id="sprint-search" type="search" name="search" value="{{ request('search') }}" placeholder="Search sprint name or goal">
            </label>

            <label class="select-box" for="status-filter">
                <span>Status</span>
                <select id="status-filter" name="status">
                    <option value="all" {{ request('status') === 'all' || ! request('status') ? 'selected' : '' }}>All</option>
                    <option value="planned" {{ request('status') === 'planned' ? 'selected' : '' }}>Planned</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </label>

            <button class="button button-primary button-small" type="submit">Apply</button>

            @if (request()->has('search') || (request('status') && request('status') !== 'all'))
                <a class="button button-quiet button-small" href="{{ route('sprints.index') }}">Clear</a>
            @endif
        </form>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Sprint overview</h2>
                <p>Tracked work across sprint status categories</p>
            </div>
            <span class="count-pill">{{ $sprints->total() }} total</span>
        </div>

        @if ($sprints->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">＋</div>
                <h3>No matching sprints</h3>
                <p>Try a different keyword or create your first sprint to get your delivery plan started.</p>
                <a class="button button-primary" href="{{ route('sprints.create') }}">Create Sprint</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Sprint Name</th>
                            <th>Sprint Goal</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th class="actions-heading">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sprints as $sprint)
                            <tr>
                                <td>#{{ $sprint->id }}</td>
                                <td>
                                    <a class="sprint-name" href="{{ route('sprints.show', $sprint) }}">{{ $sprint->name }}</a>
                                </td>
                                <td>
                                    <span class="sprint-goal">{{ $sprint->goal ?: 'No goal specified' }}</span>
                                </td>
                                <td>{{ $sprint->starts_on->format('M d, Y') }}</td>
                                <td>{{ $sprint->ends_on->format('M d, Y') }}</td>
                                <td><span class="status status-{{ $sprint->status }}">{{ ucfirst($sprint->status) }}</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('sprints.show', $sprint) }}">View</a>
                                        <a href="{{ route('sprints.edit', $sprint) }}">Edit</a>
                                        <form action="{{ route('sprints.destroy', $sprint) }}" method="POST" onsubmit="return confirm('Delete this sprint? This action cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="link-danger" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($sprints->hasPages())
                <div class="pagination-wrap">
                    {{ $sprints->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection
