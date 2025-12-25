<?php

namespace App\Http\Controllers;

use App\Models\TrueFalseQuestion;
use Illuminate\Http\Request;

class TrueFalseQuestionController extends Controller
{
    public function store(Request $request)
    {
        return TrueFalseQuestion::create($request->all());
    }
}

