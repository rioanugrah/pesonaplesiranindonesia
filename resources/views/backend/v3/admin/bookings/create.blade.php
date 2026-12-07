@extends('layouts.backend.v3.admin.app')

@section('title', 'Tambah Booking')

@section('content')
<main class="flex-1 min-w-0 overflow-y-auto bg-slate-50 p-6">

    <div class="mb-6">
        <a href="{{ route('admin.bookings.index') }}"
            class="text-sm text-slate-500 hover:text-blue-600">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Bookings
        </a>

        <h1 class="text-2xl font-bold text-slate-800 mt-3">
            Tambah Booking
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            Buat pemesanan wisatawan baru.
        </p>
    </div>

    <form action="{{ route('admin.bookings.store') }}" method="POST">
        @csrf

        @include('backend.v3.admin.bookings.partials.form')

    </form>

</main>
@endsection