@extends('layouts.admin')

@section('title', 'Tambah Proyek')

@section('content')
<a class="text-sm font-semibold text-blue-800 hover:underline" href="{{ route('admin.portfolio.index') }}">← Kembali ke portofolio</a>
<h1 class="mt-3 text-3xl font-bold">Tambah proyek</h1>
@php($isEditing = false)
@php($action = route('admin.portfolio.store'))
@include('admin.portfolio._form')
@endsection
