@extends('layouts.admin')

@section('title', 'Tambah Dataset Training')

@section('pageTitle', 'Tambah Dataset Training')

@section('content')
<div>
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Tambah Dataset Training</h1>
        <p class="mt-1.5 text-sm text-gray-500">Masukkan data historis untuk dataset training C4.5.</p>
    </div>

    <form action="{{ route('admin.training-datasets.store') }}" method="POST">
        @csrf
        @include('admin.training-datasets._form')
    </form>
</div>
@endsection
