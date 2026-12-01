@extends('layouts.app')

@section('title', $conference->title)

@section('content')
    <article>
        <h1>{{ $conference->title }}</h1>
        <p><strong>{{ __('app.date') }}:</strong> {{ $conference->date->format('Y-m-d') }}</p>
        <p><strong>{{ __('app.address') }}:</strong> {{ $conference->address }}</p>
        <h2 class="h5">{{ __('app.description') }}</h2>
        <p>{{ $conference->description }}</p>

        <a class="btn" href="{{ route('conferences.index') }}">{{ __('app.cancel') }}</a>
        @auth
            <a class="btn btn-primary" href="{{ route('conferences.edit', $conference) }}">{{ __('app.edit') }}</a>
        @endauth
    </article>
@endsection
