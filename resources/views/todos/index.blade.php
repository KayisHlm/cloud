@extends('layouts.app')

@section('title', 'ToDo List')

@section('content')
    @include('todos.partials.index-content', ['todos' => $todos, 'summary' => $summary])
@endsection
