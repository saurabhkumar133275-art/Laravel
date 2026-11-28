@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">WORKSPACE SETTINGS</p>
            <h1>Settings</h1>
            <p class="page-description">Manage your sprint workspace preferences.</p>
        </div>
    </section>

    <section class="settings-grid">
        <article class="panel panel-strong">
            <div class="panel-heading">
                <div>
                    <h2>Workspace preferences</h2>
                    <p>Core sprint board settings</p>
                </div>
            </div>
            <ul class="settings-list">
                <li>Default sprint status: Planned</li>
                <li>Auto-close completed sprints: Enabled</li>
                <li>Weekly sprint summary: Enabled</li>
            </ul>
        </article>

        <article class="panel panel-strong">
            <div class="panel-heading">
                <div>
                    <h2>Team configuration</h2>
                    <p>Current workspace summary</p>
                </div>
            </div>
            <ul class="settings-list">
                <li>Total sprint records: {{ \App\Models\Sprint::count() }}</li>
                <li>Active sprint count: {{ \App\Models\Sprint::where('status', 'active')->count() }}</li>
                <li>Completed sprint count: {{ \App\Models\Sprint::where('status', 'completed')->count() }}</li>
            </ul>
        </article>
    </section>
@endsection
