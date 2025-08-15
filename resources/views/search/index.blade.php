@extends('layout')

@section('content')

<div class="d-flex justify-content-center mt-5">
    <form class="row g-3 align-items-center">
        <div class="col-auto">
            <input type="text" class="form-control" placeholder="Enter category">
        </div>
        <div class="col-auto">
            <button type="button" class="btn btn-primary">Search</button>
        </div>
    </form>
</div>

@endsection