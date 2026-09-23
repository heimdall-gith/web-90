@extends('layouts.admin')

@section('title', 'Edit Dataset Training')

@section('pageTitle', 'Edit Dataset Training')

@section('content')
<div>
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Edit Dataset Training #{{ $trainingDataset->id }}</h1>
        <p class="mt-1.5 text-sm text-gray-500">Perbarui data dataset training.</p>
    </div>

    <form action="{{ route('admin.training-datasets.update', $trainingDataset) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.training-datasets._form')
    </form>
</div>
@endsection
