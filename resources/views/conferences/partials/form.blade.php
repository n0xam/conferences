<form action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="form-group">
        <label class="form-label" for="title">{{ __('app.title') }}</label>
        <input class="form-input" id="title" name="title" type="text" value="{{ old('title', $conference->title ?? '') }}" required>
        @error('title')
            <p class="form-input-hint">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="description">{{ __('app.description') }}</label>
        <textarea class="form-input" id="description" name="description" rows="5" required>{{ old('description', $conference->description ?? '') }}</textarea>
        @error('description')
            <p class="form-input-hint">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="date">{{ __('app.date') }}</label>
        <input class="form-input" id="date" name="date" type="date" value="{{ old('date', isset($conference) ? $conference->date->format('Y-m-d') : '') }}" required data-date-picker>
        @error('date')
            <p class="form-input-hint">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="address">{{ __('app.address') }}</label>
        <input class="form-input" id="address" name="address" type="text" value="{{ old('address', $conference->address ?? '') }}" required>
        @error('address')
            <p class="form-input-hint">{{ $message }}</p>
        @enderror
    </div>

    <button class="btn btn-primary" type="submit">{{ $button }}</button>
    <a class="btn" href="{{ route('conferences.index') }}">{{ __('app.cancel') }}</a>
</form>
