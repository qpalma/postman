@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>{{ __('messages.car_owners') }}</h2>

        @auth
            @if(auth()->user()->hasRole(['moderator', 'admin']))
                <a href="{{ route('owners.create') }}" class="btn btn-primary mb-3">
                    {{ __('messages.add_owner') }}
                </a>

                <a href="{{ route('cars.create') }}" class="btn btn-success mb-3 ms-2">
                    {{ __('messages.add_car') }}
                </a>
            @endif
        @endauth

        <table class="table table-bordered">
            <tr>
                <th>{{ __('messages.id') }}</th>
                <th>{{ __('messages.name') }}</th>
                <th>{{ __('messages.surname') }}</th>
                <th>{{ __('messages.owner_actions') }}</th>
                <th>{{ __('messages.cars') }}</th>
                <th>Car Photo</th>
                <th>{{ __('messages.car_actions') }}</th>
            </tr>

            @foreach($owners as $owner)
                <tr>
                    <td>{{ $owner->id }}</td>
                    <td>{{ $owner->name }}</td>
                    <td>{{ $owner->surname }}</td>
                    <td>
                        @auth
                            @if(auth()->user()->hasRole(['moderator', 'admin']))
                                <a href="{{ route('owners.edit',$owner) }}" class="btn btn-warning btn-sm">
                                    {{ __('messages.edit') }}
                                </a>
                            @endif

                            @if(auth()->user()->hasRole(['admin']))
                                <form action="{{ route('owners.destroy',$owner) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">{{ __('messages.delete') }}</button>
                                </form>
                            @endif
                        @else
                            <span class="text-muted">{{ __('messages.view_only') }}</span>
                        @endauth
                    </td>

                    <td>
                        @foreach($owner->cars as $car)
                            {{ $car->brand }} {{ $car->model }} ({{ $car->reg_number }}) <br>
                        @endforeach
                    </td>
                    <td>
                        @if($owner->cars->first() && $owner->cars->first()->photos->first())

                            <img
                                src="{{ asset('storage/' . $owner->cars->first()->photos->first()->path) }}"
                                style="
                width: 120px;
                height: 80px;
                object-fit: cover;
                border-radius: 8px;
            "
                            >

                        @else
                            No photo
                        @endif
                    </td>
                    <td>
                        @foreach($owner->cars as $car)
                            @auth
                                @if(auth()->user()->hasRole(['moderator', 'admin']))
                                    <a href="{{ route('cars.edit',$car) }}" class="btn btn-warning btn-sm">
                                        {{ __('messages.edit') }}
                                    </a>
                                @endif

                                @if(auth()->user()->hasRole(['admin']))
                                    <form action="{{ route('cars.destroy',$car) }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">{{ __('messages.delete') }}</button>
                                    </form>
                                @endif
                            @else
                                <span class="text-muted">{{ __('messages.view_only') }}</span>
                            @endauth
                            <br><br>
                        @endforeach
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
