<?php

namespace App\Http\Controllers;

use App\Models\ShortAnswerQuestion;
use Illuminate\Http\Request;

class ShortAnswerQuestionController extends Controller
{
    public function store(Request $request)
    {
        return ShortAnswerQuestion::create($request->all());
    }
}

