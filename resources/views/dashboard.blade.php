@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">SPRINT INSIGHTS</p>
            <h1>Dashboard</h1>
            <p class="page-description">Track your sprints. Deliver better, faster.</p>
        </div>
        <a class="button button-primary" href="{{ route('sprints.create') }}">＋ Create New Sprint</a>
    </section>

    @php
        $totalSprints = \App\Models\Sprint::count();
        $plannedSprints = \App\Models\Sprint::where('status', 'planned')->count();
        $activeSprints = \App\Models\Sprint::where('status', 'active')->count();
        $completedSprints = \App\Models\Sprint::where('status', 'completed')->count();
        $total = max($totalSprints, 1);
    @endphp

    <section class="stats-grid" aria-label="Sprint statistics">
        <article class="stat-card stat-violet">
            <span class="stat-icon">◷</span>
            <div>
                <p>Total Sprints</p>
                <strong>{{ $totalSprints }}</strong>
            </div>
        </article>

        <article class="stat-card stat-amber">
            <span class="stat-icon">◌</span>
            <div>
                <p>Planned Sprints</p>
                <strong>{{ $plannedSprints }}</strong>
            </div>
        </article>

        <article class="stat-card stat-green">
            <span class="stat-icon">✓</span>
            <div>
                <p>Active Sprints</p>
                <strong>{{ $activeSprints }}</strong>
            </div>
        </article>

        <article class="stat-card stat-blue">
            <span class="stat-icon">▣</span>
            <div>
                <p>Completed Sprints</p>
                <strong>{{ $completedSprints }}</strong>
            </div>
        </article>
    </section>

    <section class="dashboard-grid">
        <article class="panel panel-strong">
            <div class="panel-heading">
                <div>
                    <h2>Sprint progress overview</h2>
                    <p>Current sprint mix across your workspace</p>
                </div>
            </div>

            <div class="progress-stack">
                <div class="progress-row">
                    <div class="progress-labels">
                        <span>Planned</span>
                        <strong>{{ $plannedSprints }}</strong>
                    </div>
                    <div class="progress-bar"><span style="width: {{ ($plannedSprints / $total) * 100 }}%"></span></div>
                </div>

                <div class="progress-row">
                    <div class="progress-labels">
                        <span>Active</span>
                        <strong>{{ $activeSprints }}</strong>
                    </div>
                    <div class="progress-bar green"><span style="width: {{ ($activeSprints / $total) * 100 }}%"></span></div>
                </div>

                <div class="progress-row">
                    <div class="progress-labels">
                        <span>Completed</span>
                        <strong>{{ $completedSprints }}</strong>
                    </div>
                    <div class="progress-bar blue"><span style="width: {{ ($completedSprints / $total) * 100 }}%"></span></div>
                </div>
            </div>
        </article>

        <article class="panel panel-strong">
            <div class="panel-heading">
                <div>
                    <h2>Delivery focus</h2>
                    <p>Momentum at a glance</p>
                </div>
            </div>

            <div class="focus-list">
                <div class="focus-item">
                    <span class="focus-badge focus-violet">P</span>
                    <div>
                        <strong>{{ $plannedSprints }} planned</strong>
                        <small>Upcoming sprint work</small>
                    </div>
                </div>
                <div class="focus-item">
                    <span class="focus-badge focus-green">A</span>
                    <div>
                        <strong>{{ $activeSprints }} active</strong>
                        <small>Currently in motion</small>
                    </div>
                </div>
                <div class="focus-item">
                    <span class="focus-badge focus-blue">C</span>
                    <div>
                        <strong>{{ $completedSprints }} completed</strong>
                        <small>Successfully shipped</small>
                    </div>
                </div>
            </div>
        </article>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Recent Sprints</h2>
                <p>Latest sprint activity in your workspace</p>
            </div>
            <a class="link-quiet" href="{{ route('sprints.index') }}">View All</a>
        </div>

        @if ($recentSprints->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">＋</div>
                <h3>No sprints yet</h3>
                <p>Start by creating your first sprint and map the work that matters most.</p>
                <a class="button button-primary" href="{{ route('sprints.create') }}">Create your first sprint</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Sprint</th>
                            <th>Goal</th>
                            <th>Dates</th>
                            <th>Status</th>
                            <th class="actions-heading">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentSprints as $sprint)
                            <tr>
                                <td>
                                    <a class="sprint-name" href="{{ route('sprints.show', $sprint) }}">{{ $sprint->name }}</a>
                                </td>
                                <td>
                                    <span class="sprint-goal">{{ $sprint->goal ?: 'No specific goal added yet' }}</span>
                                </td>
                                <td class="timeline">
                                    <span>{{ $sprint->starts_on->format('M j, Y') }}</span>
                                    <span class="date-arrow">→</span>
                                    <span>{{ $sprint->ends_on->format('M j, Y') }}</span>
                                </td>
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
        @endif
    </section>
@endsection
