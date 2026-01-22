@extends('layout')
@section('title')
    User Details
@endsection
@section('content')
    <a href="" class="btn bn-success btn-sm mb-3">Add New</a>
    <table class="table table-bordered table-striped">
        <tr>
            <th width="80px">Name :</th>
            <td>{{ $users->name }}</td>
        </tr>
        <tr>
            <th>Email :</th>
            <td>{{ $users->email }}</td>
        </tr>
        <tr>
            <th>Age :</th>
            <td>{{ $users->age }}</td>
        </tr>
        <tr>
            <th>City :</th>
            <td>{{ $users->city }}</td>
        </tr>
    </table>
    <a href="{{ route('user.index') }}" class="btn btn-danger">Back</a>
@endsection
