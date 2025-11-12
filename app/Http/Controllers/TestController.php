<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;
use App\Models\Result;
use Illuminate\Support\Facades\Auth;

class TestController extends Controller
{

     public function index()
    {
        $tests = Test::with('questions')->get();
         if (Auth::check()) {
        foreach ($tests as $test) {
            $attempt = Result::where('user_id', Auth::id())
                ->where('test_id', $test->id)
                ->count();

            $test->can_attempt = $test->attempt_limit === null || $attempt < $test->attempt_limit;
            $test->attempt_done = $attempt;
        }
    }
        return view('test.index', compact('tests'));
        
    }
}
