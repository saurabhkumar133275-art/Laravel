@extends('layouts.app')

@section('title', 'Edit sprint')

@section('content')
    <div class="sprint-form-page">
        <div class="breadcrumb"><a href="{{ route('sprints.index') }}">Sprints</a><span>/</span><a href="{{ route('sprints.show', $sprint) }}">{{ $sprint->name }}</a><span>/</span><span>Edit</span></div>
        <section class="form-heading">
            <div class="heading-icon">✎</div>
            <div><p class="eyebrow">KEEP IT CURRENT</p><h1>Edit sprint</h1><p class="page-description">Update the sprint details as plans evolve.</p></div>
        </section>
        @include('sprints.form', ['sprint' => $sprint, 'submitLabel' => 'Save changes'])
    </div>
@endsection
