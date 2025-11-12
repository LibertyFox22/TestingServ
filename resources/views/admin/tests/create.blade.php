@extends('layouts.main')

@section('content')
<div class="container">
    <h2 class="title">Создание нового теста</h2>

    <form action="{{ route('admin.tests.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Название теста</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Предмет</label>
            <select name="subject_id" class="form-select">
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Лимит попыток</label>
            <input type="number" name="attempt_limit" class="form-control">
        </div>

        <button type="submit" class="ready">Создать</button>
        <a href="{{ route('admin.tests.index') }}" class="btn btn-secondary">Назад</a>
    </form>
</div>
@endsection
