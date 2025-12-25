@extends('admin.layouts.app')

@section('title')

@endsection
@section('header')

@endsection
@section('content')
        <div class="container">
            <h2>Список вопросов</h2>

            <a href="{{ route('questions.create') }}" class="btn btn-primary mb-3">
                + Добавить вопрос
            </a>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered">
                <tr>
                    <th>#</th>
                    <th>Вопрос</th>
                    <th>Тип</th>
                    <th>Баллы</th>
                    <th>Действия</th>
                </tr>

                @foreach($questions as $q)
                    <tr>
                        <td>{{ $q->id }}</td>
                        <td>{{ $q->question }}</td>
                        <td>{{ $q->testType->name ?? '-' }}</td>
                        <td>{{ $q->score }}</td>
                        <td>
                            <a href="{{ route('questions.show', $q) }}" class="btn btn-info btn-sm">👁</a>
                            <a href="{{ route('questions.edit', $q) }}" class="btn btn-warning btn-sm">✏</a>

                            <form action="{{ route('questions.destroy', $q) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">🗑</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    @endsection




