@extends('layouts.app')

@section('title', 'Tambah Data')

@section('content')
    @include('todos.partials.form-content', [
        'eyebrow' => 'Form Tambah',
        'heading' => 'Tambah Data Baru',
        'submitLabel' => 'Simpan',
        'action' => route('todos.store'),
    ])
@endsection
