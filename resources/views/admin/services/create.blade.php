@extends('layouts.admin')

@section('title', 'Tambah Layanan')

@section('content')
<a class="text-sm font-semibold text-blue-800 hover:underline" href="{{ route('admin.services.index') }}">← Kembali ke layanan</a>
<h1 class="mt-3 text-3xl font-bold">Tambah layanan</h1>
@php($isEditing = false)
@php($action = route('admin.services.store'))
@include('admin.services._form')
@endsection
