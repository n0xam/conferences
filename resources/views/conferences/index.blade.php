@extends('layouts.app')

@section('title', __('app.conference_list'))

@section('content')
    <div class="columns">
        <div class="column col-12">
            <div class="columns">
                <div class="column col-8">
                    <h1>{{ __('app.conference_list') }}</h1>
                </div>
                @auth
                    <div class="column col-4 text-right">
                        <a class="btn btn-primary" href="{{ route('conferences.create') }}">
                            {{ __('app.add_conference') }}
                        </a>
                    </div>
                @endauth
            </div>

            @forelse ($conferences as $conference)
                <div class="card conference-card">
                    <div class="card-header">
                        <h2 class="card-title h5">{{ $conference->title }}</h2>
                        <div class="card-subtitle text-gray">
                            {{ $conference->date->format('Y-m-d') }} · {{ $conference->address }}
                        </div>
                    </div>
                    <div class="card-body">
                        {{ \Illuminate\Support\Str::limit($conference->description, 180) }}
                    </div>
                    <div class="card-footer">
                        <a class="btn" href="{{ route('conferences.show', $conference) }}">{{ __('app.view') }}</a>
                        @auth
                            <a class="btn" href="{{ route('conferences.edit', $conference) }}">{{ __('app.edit') }}</a>
                            <form class="inline-form" action="{{ route('conferences.destroy', $conference) }}" method="POST" data-confirm="{{ __('app.confirm_delete') }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-error" type="submit">{{ __('app.delete') }}</button>
                            </form>
                        @endauth
                    </div>
                </div>
            @empty
                <p>{{ __('app.no_conferences') }}</p>
            @endforelse
        </div>
    </div>
@endsection
