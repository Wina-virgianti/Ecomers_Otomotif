@extends('layouts.main')

@section('title', 'Tambah User')

@section('content')
    <div class="row">
        <form class="card col-lg-6" action="{{ route('user.store') }}" method="POST">
            <div class="card-body">
                @include('user.partials._form')
            </div>
        </form>
    </div>
@endsection
