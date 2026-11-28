<form class="panel sprint-form" action="{{ $sprint ? route('sprints.update', $sprint) : route('sprints.store') }}" method="POST">
    @csrf
    @if ($sprint)
        @method('PUT')
    @endif

    <div class="form-section-title"><span>01</span><div><h2>Sprint details</h2><p>Give this sprint a name your team will recognize.</p></div></div>
    <div class="field @error('name') has-error @enderror">
        <label for="name">Sprint name <span class="required">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $sprint?->name) }}" placeholder="e.g. Checkout experience" maxlength="255" required autofocus aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}">
        @error('name')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div class="field @error('goal') has-error @enderror">
        <label for="goal">Sprint goal <span class="optional">Optional</span></label>
        <textarea id="goal" name="goal" rows="4" maxlength="5000" placeholder="What outcome should the team achieve by the end of this sprint?" aria-invalid="{{ $errors->has('goal') ? 'true' : 'false' }}">{{ old('goal', $sprint?->goal) }}</textarea>
        <span class="field-hint">A shared goal helps everyone stay focused on the outcome.</span>
        @error('goal')<p class="field-error">{{ $message }}</p>@enderror
    </div>

    <div class="form-section-title section-spaced"><span>02</span><div><h2>Timeline &amp; status</h2><p>Choose when your team will work on this sprint.</p></div></div>
    <div class="field-grid">
        <div class="field @error('starts_on') has-error @enderror">
            <label for="starts_on">Start date <span class="required">*</span></label>
            <input id="starts_on" name="starts_on" type="date" value="{{ old('starts_on', $sprint?->starts_on?->format('Y-m-d')) }}" required aria-invalid="{{ $errors->has('starts_on') ? 'true' : 'false' }}">
            @error('starts_on')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="field @error('ends_on') has-error @enderror">
            <label for="ends_on">End date <span class="required">*</span></label>
            <input id="ends_on" name="ends_on" type="date" value="{{ old('ends_on', $sprint?->ends_on?->format('Y-m-d')) }}" required aria-invalid="{{ $errors->has('ends_on') ? 'true' : 'false' }}">
            @error('ends_on')<p class="field-error">{{ $message }}</p>@enderror
        </div>
    </div>
    <div class="field status-field @error('status') has-error @enderror">
        <label for="status">Status <span class="required">*</span></label>
        <select id="status" name="status" required aria-invalid="{{ $errors->has('status') ? 'true' : 'false' }}">
            @foreach (['planned' => 'Planned', 'active' => 'Active', 'completed' => 'Completed'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $sprint?->status ?? 'planned') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<p class="field-error">{{ $message }}</p>@enderror
    </div>

    <div class="form-actions">
        <a class="button button-quiet" href="{{ $sprint ? route('sprints.show', $sprint) : route('sprints.index') }}">Cancel</a>
        <button class="button button-primary" type="submit">{{ $submitLabel }} <span aria-hidden="true">→</span></button>
    </div>
</form>
@if ($errors->any())
    <div class="validation-summary" role="alert">Please review the highlighted fields and try again.</div>
@endif
