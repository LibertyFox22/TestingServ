@extends('layouts.main')

@section('content')
<div class="container">
    <h2 class="title">{{ $test->title }}</h2>
    <div class="alert alert-warning mt-3">
        <strong>Вы исчерпали лимит попыток!</strong>
        <p>Этот тест можно пройти только {{ $test->attempt_limit }} раз(а).</p>
    </div>
    <a href="{{ route('tests.index') }}" class="btn btn-primary mt-3">← Назад ко всем тестам</a>
</div>
@endsection