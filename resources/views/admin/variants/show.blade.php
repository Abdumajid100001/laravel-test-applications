@extends('admin.layouts.app')

@section('title')
@endsection

@section('header')
@endsection

@section('content')
    <h2>Вариант ответа</h2>

    <p><b>Вопрос:</b> {{ $variant->question->question }}</p>
    <p><b>Текст варианта:</b> {{ $variant->text }}</p>
    <p><b>Правильный:</b> {{ $variant->is_correct ? 'Да' : 'Нет' }}</p>

    <a href="{{ route('variants.edit', $variant) }}">Редактировать</a>
    <a href="{{ route('variants.index') }}">Назад</a>
@endsection
