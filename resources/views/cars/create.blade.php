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
        <h2>{{ __('messages.create_car') }}</h2>

        <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>{{ __('messages.reg_number') }}</label>
                <input type="text" name="reg_number" class="form-control" value="{{ old('reg_number') }}">
            </div>

            <div class="mb-3">
                <label>{{ __('messages.brand') }}</label>
                <input type="text" name="brand" class="form-control" value="{{ old('brand') }}">
            </div>

            <div class="mb-3">
                <label>{{ __('messages.model') }}</label>
                <input type="text" name="model" class="form-control" value="{{ old('model') }}">
            </div>

            <div class="mb-3">
                <label>{{ __('messages.owner') }}</label>
                <select name="owner_id" class="form-control">
                    <option value="">{{ __('messages.select_owner') }}</option>
                    @foreach($owners as $owner)
                        <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>
                            {{ $owner->name }} {{ $owner->surname }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Photos</label>

                <input
                    type="file"
                    name="photos[]"
                    class="form-control"
                    multiple
                >
            </div>

            <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
            <a href="{{ route('owners.index') }}" class="btn btn-secondary">{{ __('messages.back') }}</a>
        </form>
    </div>
@endsection
