@extends('layouts.app')

@section('title', 'Plan a sprint')

@section('content')
    <div class="sprint-form-page">
        <div class="breadcrumb"><a href="{{ route('sprints.index') }}">Sprints</a><span>/</span><span>New sprint</span></div>
        <section class="form-heading">
            <div class="heading-icon">✳</div>
            <div><p class="eyebrow">MAKE IT COUNT</p><h1>Plan a sprint</h1><p class="page-description">Set a clear goal and give your team a timeline.</p></div>
        </section>
        @include('sprints.form', ['sprint' => null, 'submitLabel' => 'Create sprint'])
    </div>
@endsection
