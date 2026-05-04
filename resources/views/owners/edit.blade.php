@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>{{ __('messages.edit_owner') }}</h2>

        <form action="{{ route('owners.update', $owner->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>{{ __('messages.name') }}</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name', $owner->name) }}">
            </div>

            <div class="mb-3">
                <label>{{ __('messages.surname') }}</label>
                <input type="text" name="surname" class="form-control"
                       value="{{ old('surname', $owner->surname) }}">
            </div>

            <button type="submit" class="btn btn-primary">{{ __('messages.update') }}</button>
            <a href="{{ route('owners.index') }}" class="btn btn-secondary">{{ __('messages.back') }}</a>
        </form>
    </div>

@endsection
