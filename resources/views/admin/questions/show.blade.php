@extends('admin.layouts.app')

@section('title')
@endsection

@section('header')

@endsection

@section('content')
    <div class="container">
        <h2>Просмотр вопроса</h2>

        <p><b>Тип:</b> {{ $question->testType->name }}</p>
        <p><b>Вопрос:</b> {{ $question->question }}</p>
        <p><b>Баллы:</b> {{ $question->score }}</p>
        <a href="{{ route('questions.index') }}" class="btn btn-secondary">Назад</a>
    </div>
@endsection

