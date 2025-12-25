@extends('admin.layouts.app')

@section('title')
@endsection

@section('header')

@endsection

    @section('content')
        <div class="container">
            <h2>Добавить вопрос</h2>

            <form method="POST" action="{{ route('questions.store') }}">
                @csrf

                <div class="mb-3">
                    <label>Тип вопроса</label>
                    <select name="test_type_id" class="form-control">
                        @foreach($testTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>


                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Вопрос</label>
                    <textarea name="question" class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label>Баллы</label>
                    <input type="number" name="score" class="form-control">
                </div>

                <button class="btn btn-success">Сохранить</button>
            </form>
        </div>
    @endsection


