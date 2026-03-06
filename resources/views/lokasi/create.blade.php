@extends('layouts.main')

@section('title', 'Tambah Lokasi')

@section('content')
    <div class="row">
        <form class="card col-lg-6" action="{{ route('lokasi.store') }}" method="POST">
            <div class="card-body">
                @include('lokasi.partials._form')
            </div>
        </form>
    </div>
@endsection
