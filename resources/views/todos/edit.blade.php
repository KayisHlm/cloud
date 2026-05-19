@extends('layouts.app')

@section('title', 'Ubah Data')

@section('content')
    @include('todos.partials.form-content', [
        'todo' => $todo,
        'eyebrow' => 'Form Ubah',
        'heading' => 'Perbarui Data',
        'submitLabel' => 'Perbarui',
        'action' => route('todos.update', $todo),
    ])
@endsection
