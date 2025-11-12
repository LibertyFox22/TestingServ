<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Result;
use Illuminate\Support\Facades\Auth;

class ResultController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
public function index()
{
    $results = \App\Models\Result::with('test')
        ->where('user_id', \Auth::id())
        ->get()
        ->map(function ($result) {
            if (!$result->percentage && $result->total > 0) {
                $result->percentage = round(($result->score / $result->total) * 100);
            }

            if ($result->percentage >= 85) {
                $result->grade = 5;
                $result->rowClass = 'success';
            } elseif ($result->percentage >= 65) {
                $result->grade = 4;
                $result->rowClass = 'success1';
            } elseif ($result->percentage >= 40) {
                $result->grade = 3;
                $result->rowClass = 'warning';
            } else {
                $result->grade = 2;
                $result->rowClass = 'danger';
            }

            return $result;
        });

    return view('results.index', compact('results'));
}
}
