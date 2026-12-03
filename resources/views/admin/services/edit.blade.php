@extends('layouts.admin')

@section('title', 'Edit Layanan')

@section('content')
<a class="text-sm font-semibold text-blue-800 hover:underline" href="{{ route('admin.services.index') }}">← Kembali ke layanan</a>
<h1 class="mt-3 text-3xl font-bold">Edit layanan</h1>
@php($isEditing = true)
@php($action = route('admin.services.update', $service))
@include('admin.services._form')
@endsection
