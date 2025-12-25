<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\TestType;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
public function index()
{
$questions = Question::with('testType')->latest()->get();
return view('admin.questions.index', compact('questions'));
}

public function create()
{
$testTypes = TestType::all();
return view('admin.questions.create', compact('testTypes'));
}

public function store(Request $request)
{
$request->validate([
'test_type_id' => 'required|exists:test_types,id',
'question'     => 'required|string',
'score'        => 'required|integer|min:1',
]);

Question::create($request->all());

return redirect()->route('questions.index')
->with('success', 'Вопрос добавлен');
}

public function show(Question $question)
{
return view('admin.questions.show', compact('question'));
}

public function edit(Question $question)
{
$testTypes = TestType::all();
return view('admin.questions.edit', compact('question', 'testTypes'));
}

public function update(Request $request, Question $question)
{
$request->validate([
'test_type_id' => 'required|exists:test_types,id',
'question'     => 'required|string',
'score'        => 'required|integer|min:1',
]);

$question->update($request->all());

return redirect()->route('questions.index')
->with('success', 'Вопрос обновлён');
}

public function destroy(Question $question)
{
$question->delete();

return redirect()->route('questions.index')
->with('success', 'Вопрос удалён');
}
}
