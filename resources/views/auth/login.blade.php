@extends('layouts.app')

@section('title', __('app.login'))

@section('content')
    <div class="columns">
        <div class="column col-6 col-md-12 col-mx-auto">
            <h1>{{ __('app.login') }}</h1>

            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">{{ __('app.email') }}</label>
                    <input class="form-input" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <p class="form-input-hint">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">{{ __('app.password') }}</label>
                    <input class="form-input" id="password" name="password" type="password" required>
                    @error('password')
                        <p class="form-input-hint">{{ $message }}</p>
                    @enderror
                </div>

                <label class="form-checkbox">
                    <input name="remember" type="checkbox" value="1">
                    <i class="form-icon"></i> {{ __('app.remember_me') }}
                </label>

                <button class="btn btn-primary" type="submit">{{ __('app.login') }}</button>
            </form>
        </div>
    </div>
@endsection
