@extends('layouts.main')

@section('title', 'Barang')

@section('content')
<div class="card">
    <div class="card-body">
        @include('barang.partials.toolbar')
        <x-notif-alert class="mt-4" />
    </div>

    @include('barang.partials.list-barang')

    <div class="card-body">
        {{ $barangs->links() }}
    </div>
</div>
@endsection
