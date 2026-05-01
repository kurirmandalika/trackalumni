@extends('layouts.app')

@section('title', 'Edit Alumni')
@section('heading', 'Edit Alumni')

@section('content')

<nav class="flex items-center gap-2 text-sm text-ink-muted mb-6">
    <a href="{{ route('alumni.show', $data['id']) }}" class="hover:text-matcha-600 transition inline-flex items-center gap-1.5">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Detail Alumni
    </a>
    <span class="text-ink-muted">/</span>
    <span class="text-ink-primary font-medium">Edit Data</span>
</nav>

<div class="mb-6">
    <h2 class="text-2xl font-semibold tracking-tight text-ink-primary">Edit Data Alumni</h2>
    <p class="text-ink-secondary mt-1 text-sm">Lengkapi data tracking sesuai instruksi tugas.</p>
</div>

@if($errors->any())
    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-red-800">
        <p class="font-semibold mb-2">Mohon perbaiki kesalahan berikut:</p>
        <ul class="list-disc list-inside text-sm space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('alumni.update', $data['id']) }}" class="space-y-6">
    @csrf
    @method('PATCH')

    @include('alumni._form', ['data' => $data])

    <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-6 border-t border-milk-300">
        <a href="{{ route('alumni.show', $data['id']) }}" class="rounded-md border border-milk-400 px-5 py-2 text-sm font-medium text-ink-secondary hover:bg-milk-100 transition text-center">
            Batal
        </a>
        <button type="submit" class="rounded-md bg-matcha-600 hover:bg-matcha-700 active:bg-matcha-800 px-5 py-2 text-sm font-semibold text-milk-100 transition">
            Simpan Perubahan
        </button>
    </div>
</form>

@endsection
