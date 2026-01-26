@extends('layout')
@section('title')
    Update User
@endsection
@section('content')
    <form action="{{ route('user.update', $users->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="username" class="form-label">User Name</label>
            <input type="text" value="{{ $users->name }}" class="form-control" name="username">
        </div>
        <div class="mb-3">
            <label for="useremail" class="form-label">User Email</label>
            <input type="email" value="{{ $users->email }}" class="form-control" name="useremail">

        </div>
        <div class="mb-3">
            <label for="username" class="form-label">User Age</label>
            <input type="number" value="{{ $users->age }}" class="form-control" name="userage">

        </div>
        <div class="mb-3">
            <label for="usercity" class="fform-label">User City</label>
            <input type="text" class="form-control" value="{{ $users->city }}" name="usercity">

        </div>
        <div class="mb-3">
            <input type="submit" value="save" class="btn btn-success">
        </div>
    </form>
@endsection
