@extends('layouts.main')

@section('title', 'Edit Barang')

@section('content')
    <form class="card"
          action="{{ route('barang.update', $barang->id) }}"
          method="post"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="card-body">
            @include('barang.partials._form', ['update' => true])
        </div>
    </form>
@endsection
