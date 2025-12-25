@extends('admin.layouts.app')

@section('title')
@endsection

@section('header')

@endsection

@section('content')
    <div class="container">
        <h2>Редактировать вопрос</h2>

        <form method="POST" action="{{ route('questions.update', $question) }}">
            @csrf @method('PUT')

            <div class="mb-3">
                <label>Тип вопроса</label>
                <select name="test_type_id" class="form-control">
                    @foreach($testTypes as $type)
                        <option value="{{ $type->id }}"
                            {{ $question->test_type_id == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Вопрос</label>
                <textarea name="question" class="form-control">{{ $question->question }}</textarea>
            </div>

            <div class="mb-3">
                <label>Баллы</label>
                <input type="number" name="score" value="{{ $question->score }}" class="form-control">
            </div>

            <button class="btn btn-primary">Обновить</button>
        </form>
    </div>
@endsection
