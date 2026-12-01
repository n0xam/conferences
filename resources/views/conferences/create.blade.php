@extends('layouts.app')

@section('title', __('app.add_conference'))

@section('content')
    <h1>{{ __('app.add_conference') }}</h1>

    @include('conferences.partials.form', [
        'action' => route('conferences.store'),
        'method' => 'POST',
        'button' => __('app.save'),
    ])
@endsection
