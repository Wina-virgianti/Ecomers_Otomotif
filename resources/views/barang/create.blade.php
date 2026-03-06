@extends('layouts.main')

@section('title', 'Tambah Barang')

@section('content')
    <form class="card" action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
        <div class="card-body">
            @include('barang.partials._form')
        </div>
    </form>
@endsection
