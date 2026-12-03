@extends('layouts.admin')

@section('title', 'Edit Proyek')

@section('content')
<a class="text-sm font-semibold text-blue-800 hover:underline" href="{{ route('admin.portfolio.index') }}">← Kembali ke portofolio</a>
<h1 class="mt-3 text-3xl font-bold">Edit proyek</h1>
@php($isEditing = true)
@php($action = route('admin.portfolio.update', $portfolio))
@include('admin.portfolio._form')
@endsection
