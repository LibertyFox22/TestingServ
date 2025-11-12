<?php

namespace App\Http\Controllers;

use App\Models\Test;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Result;


class QuestionController extends Controller
{

        public function __construct()
    {
        $this->middleware('auth')->only(['show', 'check']);
    }

    public function show($id)
    {
        $test = Test::with('questions')->findOrFail($id);

         if (Auth::check()) {
        $attempts = Result::where('user_id', Auth::id())
            ->where('test_id', $test->id)
            ->count();

        if ($test->attempt_limit !== null && $attempts >= $test->attempt_limit) {
            return view('questions.limit_reached', compact('test'));
        }
    }

        return view('question.index', compact('test'));
        
    }

    public function check(Request $request, $id)
{
    $test = Test::with('questions.answers')->findOrFail($id);
    $userAnswers = $request->input('answers', []);

    $score = 0;
    $total = $test->questions->count();

    foreach ($test->questions as $question) {
        $correctAnswer = $question->answers->where('is_correct', true)->first();
        if (isset($userAnswers[$question->id]) && $userAnswers[$question->id] == $correctAnswer->id) {
            $score++;
        }
    }
     $percentage = $total > 0 ? round(($score / $total) * 100, 2) : 0;

    if (Auth::check()) {
        Result::create([
    'user_id' => Auth::id(),
    'test_id' => $test->id,
    'score' => $score,
    'total' => $total,
    'percentage' => $percentage,
    ]);
    }

    return view('question.result', compact('test', 'score', 'total'));
}
}
