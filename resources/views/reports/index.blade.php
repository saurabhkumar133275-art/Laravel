@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">INSIGHT CENTER</p>
            <h1>Reports</h1>
            <p class="page-description">Measure monthly sprint momentum, delivery health and features.</p>
        </div>
    </section>

    <section class="toolbar">
        <form class="filter-form" method="GET" action="{{ route('reports') }}">
            <label class="select-box" for="month-filter">
                <span>Month</span>
                <input id="month-filter" type="month" name="month" value="{{ $selectedMonth }}">
            </label>
            <button class="button button-primary button-small" type="submit">View Report</button>
            @if ($selectedMonth !== now()->format('Y-m'))
                <a class="button button-quiet button-small" href="{{ route('reports') }}">Current Month</a>
            @endif
        </form>
    </section>

    <section class="stats-grid compact-grid">
        <article class="stat-card stat-violet">
            <span class="stat-icon">◎</span>
            <div>
                <p>Total Sprints</p>
                <strong>{{ $stats['total'] }}</strong>
            </div>
        </article>

        <article class="stat-card stat-amber">
            <span class="stat-icon">◌</span>
            <div>
                <p>Planned</p>
                <strong>{{ $stats['planned'] }}</strong>
            </div>
        </article>

        <article class="stat-card stat-green">
            <span class="stat-icon">◔</span>
            <div>
                <p>Active</p>
                <strong>{{ $stats['active'] }}</strong>
            </div>
        </article>

        <article class="stat-card stat-blue">
            <span class="stat-icon">▣</span>
            <div>
                <p>Completed</p>
                <strong>{{ $stats['completed'] }}</strong>
            </div>
        </article>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>{{ $monthLabel }} Sprint Report</h2>
                <p>Sprint-wise feature and goal details</p>
            </div>
            <span class="count-pill">{{ $stats['total'] }} sprints</span>
        </div>

        @if ($monthlySprints->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">◷</div>
                <h3>No sprints in {{ $monthLabel }}</h3>
                <p>Select another month or create a sprint that starts in this month.</p>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Sprint</th>
                            <th>Feature / Goal</th>
                            <th>Dates</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($monthlySprints as $sprint)
                            <tr>
                                <td>
                                    <a class="sprint-name" href="{{ route('sprints.show', $sprint) }}">{{ $sprint->name }}</a>
                                </td>
                                <td>
                                    <span class="sprint-goal">{{ $sprint->goal ?: 'No feature or goal specified' }}</span>
                                </td>
                                <td class="timeline">
                                    <span>{{ $sprint->starts_on->format('M j') }}</span>
                                    <span class="date-arrow">→</span>
                                    <span>{{ $sprint->ends_on->format('M j, Y') }}</span>
                                </td>
                                <td><span class="status status-{{ $sprint->status }}">{{ ucfirst($sprint->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
