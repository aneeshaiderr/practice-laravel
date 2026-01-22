@extends('layout')
@section('title')
    All Users Data
@endsection
@section('content')
    <a href="" class="btn btn-success btn-sm mb-3">Add New</a>
    <table class="table table-bordered table-striped">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Age</th>
            <th>City</th>
        </tr>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->age }}</td>
                <td>{{ $user->city }}</td>
            </tr>

        @endforeach
    </table>
@endsection
