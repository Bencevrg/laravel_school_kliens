@extends('layouts.app')
@section('content')
    <div class="container mt-4 text-center">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Osztályok keresése</h1>
            <form action="{{ route('classes.index') }}" method="GET" class ="mt-3 mb-5">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Keresés..." name="q">
                    <button class="btn btn-outline-secondary" type="submit">Keresés</button>
                </div>
            </form>
        </div>
        @if(count($classes) > 0)
            @foreach($classes as $class)
                <div class="card mb-3">
                    <div class="card-body">
                        <h4 class="card-title">Találat: {{ $class['name'] }} osztály</h4>
                        <form action="/kereses/{{ $class['id'] }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Törlés</button>
                        </form>
                    </div>
                    <div class="card-body">
                    <h5>Az osztály tanulói:</h5>
                    <ul>
                        @forelse($class['students'] as $student)
                            <li>{{ $student['name'] }} ({{ $student['birthdate'] }})</li>
                        @empty
                            <li class="text-muted">Ebben az osztályban nincsenek tanulók.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        @endforeach
    @else
        <p class="text-muted">Nincs találat. Kérjük, használja a fenti keresőt!</p>
    @endif
    </div>
@endsection