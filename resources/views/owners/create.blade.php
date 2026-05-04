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
        <h2>{{ __('messages.create_owner') }}</h2>

        <form action="{{ route('owners.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>{{ __('messages.name') }}</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}">
            </div>

            <div class="mb-3">
                <label>{{ __('messages.surname') }}</label>
                <input type="text" name="surname" class="form-control" value="{{ old('surname') }}">
            </div>

            <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
            <a href="{{ route('owners.index') }}" class="btn btn-secondary">{{ __('messages.back') }}</a>
        </form>
    </div>
@endsection
