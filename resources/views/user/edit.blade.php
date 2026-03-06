@extends('layouts.main')

@section('title', 'Edit User')

@section('content')
    <div class="row">
        <form class="card col-lg-6" action="{{ route('user.update', $user->id) }}" method="POST">
            @method('PUT')
            @csrf
            <div class="card-body">
                @include('user.partials._form', ['update' => true])
            </div>
        </form>
    </div>
@endsection
