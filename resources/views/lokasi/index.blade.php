@extends('layouts.main')

@section('title', 'Lokasi')

@section('content')
    <div class="card">
        <div class="card-body">
            @include('lokasi.partials.toolbar')

            <x-notif-alert class="mt-4" />

            @include('lokasi.partials.list-lokasi')

            <div class="card-body">
                {{ $lokasis->links() }}
            </div>
        </div>
    </div>
@endsection
