@extends('layouts.app')

@section('title', __('app.edit_conference'))

@section('content')
    <h1>{{ __('app.edit_conference') }}</h1>

    @include('conferences.partials.form', [
        'action' => route('conferences.update', $conference),
        'method' => 'PUT',
        'button' => __('app.update'),
    ])
@endsection
