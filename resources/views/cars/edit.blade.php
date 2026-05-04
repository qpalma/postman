@extends('layouts.app')

@section('content')
    <div class="container">

        <h2>{{ __('messages.create_car') }}</h2>

        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('cars.update', $car->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>{{ __('messages.reg_number') }}</label>
                <input type="text" name="reg_number" class="form-control"
                       value="{{ old('reg_number', $car->reg_number) }}">
            </div>

            <div class="mb-3">
                <label>{{ __('messages.brand') }}</label>
                <input type="text" name="brand" class="form-control"
                       value="{{ old('brand', $car->brand) }}">
            </div>

            <div class="mb-3">
                <label>{{ __('messages.model') }}</label>
                <input type="text" name="model" class="form-control"
                       value="{{ old('model', $car->model) }}">
            </div>

            <div class="mb-3">
                <label>{{ __('messages.owner') }}</label>
                <select name="owner_id" class="form-control">
                    <option value="">{{ __('messages.select_owner') }}</option>
                    @foreach($owners as $owner)
                        <option value="{{ $owner->id }}"
                            {{ $owner->id == $car->owner_id ? 'selected' : '' }}>
                            {{ $owner->name }} {{ $owner->surname }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Photos</label>
                <input type="file" name="photos[]" class="form-control" multiple>
            </div>

            <button type="submit" class="btn btn-primary">
                {{ __('messages.save') }}
            </button>

            <a href="{{ route('owners.index') }}" class="btn btn-secondary">
                {{ __('messages.back') }}
            </a>
        </form>

        <div class="row mt-4">
            @foreach($car->photos as $photo)
                <div class="col-md-3 mb-3">

                    <img src="{{ asset('storage/' . $photo->path) }}"
                         class="img-fluid rounded">

                    <form action="{{ route('photos.delete', $photo->id) }}"
                          method="POST"
                          class="mt-2">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            Delete
                        </button>
                    </form>

                </div>
            @endforeach
        </div>

    </div>
@endsection
