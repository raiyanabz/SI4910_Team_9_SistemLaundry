@extends('layouts.app')

@section('title', '403 - Akses Ditolak')

@section('content')
    <div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow text-center mt-10">
        <p class="text-sm font-semibold text-red-600 uppercase tracking-wider mb-2">Error 403</p>
        <h1 class="text-2xl font-bold text-gray-800 mb-3">Waduh, aksesnya dibatasi nih</h1>
        <p class="text-gray-600 mb-6">
            {{ $exception->getMessage() ?: 'Akun kamu tidak memiliki izin untuk membuka halaman khusus admin ini.' }}
        </p>
        <a href="{{ route('mesin.index') }}" class="inline-block bg-blue-600 text-white py-2 px-6 rounded-full hover:bg-blue-700">
            Kembali ke Daftar Mesin
        </a>
    </div>
@endsection
