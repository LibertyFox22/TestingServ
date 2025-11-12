<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Test;
use App\Models\Subject;
use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Answer;

class TestAdminController extends Controller
{
    public function index()
    {
        $tests = Test::with('subject')->get();
        return view('admin.tests.index', compact('tests'));
    }

    public function create()
    {
        $subjects = Subject::all();
        return view('admin.tests.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject_id' => 'nullable|exists:subjects,id',
            'attempt_limit' => 'nullable|integer|min:1',
        ]);

        Test::create($validated);

        return redirect()->route('admin.tests.index')->with('success', 'Тест успешно создан!');
    }

    public function edit($id)
{
    $test = Test::with(['questions.answers'])->findOrFail($id);
    $subjects = Subject::all();
    return view('admin.tests.edit', compact('test', 'subjects'));
}

    public function update(Request $request, $id)
{
    $test = Test::findOrFail($id);

    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'attempt_limit' => 'nullable|integer|min:1',
        'subject_id' => 'nullable|exists:subjects,id',
    ]);

    $test->update($request->only(['title', 'description', 'attempt_limit', 'subject_id']));

    return redirect()->route('admin.tests.index')->with('success', 'Тест обновлён!');
}

public function destroy($id)
{
    $test = Test::findOrFail($id);
    $test->delete();

    return redirect()->route('admin.tests.index')->with('success', 'Тест успешно удалён!');
}

public function addQuestion(Request $request, Test $test)
{
    $request->validate([
        'question_text' => 'required|string|max:255',
    ]);

    $test->questions()->create([
        'question_text' => $request->question_text,
    ]);

    return back()->with('success', 'Вопрос добавлен!');
}

public function deleteQuestion(Question $question)
{
    $question->delete();
    return back()->with('success', 'Вопрос удалён!');
}

public function addAnswer(Request $request, Question $question)
{
    $request->validate([
        'answer_text' => 'required|string|max:255',
        'is_correct' => 'nullable|boolean',
    ]);

    $question->answers()->create([
        'answer_text' => $request->answer_text,
        'is_correct' => $request->boolean('is_correct'),
    ]);

    return back()->with('success', 'Ответ добавлен!');
}

public function deleteAnswer(Answer $answer)
{
    $answer->delete();
    return back()->with('success', 'Ответ удалён!');
}
}