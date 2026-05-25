@extends('layouts.app')
@section('content')
<div class="container mt-4 text-center">
    <h1 class="mb-4">Tanulók listája</h1>
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Név</th>
                <th>Osztály</th>
                <th>Születési idő</th>
                <th>Kollégista?</th>
                <th>Ösztöndíj</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            <tr>
                <td>{{ $student['id'] }}</td>
                <td>{{ $student['name'] }}</td>
                <td>{{ $student["school_class"]['name'] ?? 'Nincs' }}</td>
                <td>{{ $student['birthdate'] }}</td>
                <td>{{ $student['is_dorm_resident'] ? 'Igen' : 'Nem' }}</td>
                <td>{{ $student['scholarship'] ?? 0 }} Ft</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection