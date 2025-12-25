<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Variant;
use App\Models\Question;
use Illuminate\Http\Request;

class VariantController extends Controller
{
    public function index()
    {
        $variants = Variant::with('question')->get();
        return view('admin.variants.index', compact('variants'));
    }

    public function create()
    {
        $questions = Question::all();
        return view('admin.variants.create', compact('questions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'text' => 'required',
            'is_correct' => 'boolean',
        ]);

        Variant::create($request->all());

        return redirect()->route('admin.variants.index');
    }
    public function show(Variant $variant)
    {
        $variant->load('question');

        return view('admin.variants.show', compact('variant'));
    }

    public function edit(Variant $variant)
    {
        $questions = Question::all();
        return view('admin.variants.edit', compact('variant', 'questions'));
    }

    public function update(Request $request, Variant $variant)
    {
        $variant->update($request->all());
        return redirect()->route('admin.variants.index');
    }

    public function destroy(Variant $variant)
    {
        $variant->delete();
        return back();
    }
}
