@extends('admin.layouts.app')

@section('title')
@endsection

@section('header')
@endsection

@section('content')
    <div class="container">
        <h2>Список Вариантов</h2>

        <a href="{{ route('variants.create') }}" class="btn btn-primary mb-3">
            + Добавить вариант
        </a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Вопрос</th>
                <th>Текст</th>
                <th>Правильный ответ</th>
                <th>Действия</th>
            </tr>

            @foreach($variants as $variant)
                <tr>
                    <td>{{ $variant->id }}</td>
                    <td>{{ $variant->question_id }}</td>
                    <td>{{ $variant->text }}</td>
                    <td>{{ $variant->is_correct }}</td>
                    <td>
                        <a href="{{ route('variants.show', $variant) }}" class="btn btn-info btn-sm">👁</a>
                        <a href="{{ route('variants.edit', $variant) }}" class="btn btn-warning btn-sm">✏</a>

                        <form action="{{ route('variants.destroy', $variant) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">🗑</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection



