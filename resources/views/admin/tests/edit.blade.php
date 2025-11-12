@extends('layouts.main')

@section('content')
<div class="container">
    <h2 class="title">Редактировать тест</h2>

    <form action="{{ route('admin.tests.update', $test->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Название</label>
            <input type="text" name="title" value="{{ old('title', $test->title) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $test->description) }}</textarea>
        </div>
         <div class="mb-3">
            <label class="form-label">Предмет</label>
            <select name="subject_id" class="form-select">
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" 
                        {{ old('subject_id', $test->subject_id) == $subject->id ? 'selected' : '' }}>
                        {{ $subject->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Лимит попыток</label>
            <input type="number" name="attempt_limit" value="{{ old('attempt_limit', $test->attempt_limit) }}" class="form-control">
        </div>

        <button type="submit" class="ready">Сохранить</button>
        <a href="{{ route('admin.tests.index') }}" class="btn btn-secondary">Отмена</a>
    </form>

<hr>

<h4 class="mt-4 mb-3">Вопросы</h4>

@foreach($test->questions as $question)
<div class="card mb-4 shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <h4 >{{ $question->question_text }}</h4>
            <form method="POST" action="{{ route('admin.questions.delete', $question->id) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
            </form>
        </div>

        {{-- Ответы --}}
        <ul class="list-group mb-3">
            @foreach($question->answers as $answer)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>
                        {{ $answer->answer_text }}
                        @if($answer->is_correct)
                            <span class="badge bg-success ms-2">Правильный</span>
                        @endif
                    </span>
                    <form action="{{ route('admin.answers.delete', $answer->id) }}" method="POST" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" title="Удалить ответ">×</button>
                    </form>
                </li>
            @endforeach
        </ul>

        {{-- Добавление нового ответа --}}
        <form method="POST" action="{{ route('admin.questions.addAnswer', $question->id) }}">
            @csrf
            <div class="input-group mb-2">
                <input type="text" name="answer_text" class="form-control" placeholder="Введите текст ответа">
                <button type="submit" class="ready">Добавить</button>
            </div>
            <div>
                <label class="form-check-label">
                    <input type="checkbox" name="is_correct" value="1" class="form-check-input"> Правильный ответ
                </label>
            </div>
        </form>
    </div>
</div>
@endforeach

{{-- Добавление нового вопроса --}}
<div class="card mt-4 border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.tests.addQuestion', $test->id) }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Новый вопрос</label>
                <input type="text" name="question_text" class="form-control" placeholder="Введите текст вопроса">
            </div>
            <button type="submit" class="ready">Добавить вопрос</button>
        </form>
    </div>
</div>
</div>
@endsection