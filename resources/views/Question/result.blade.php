@extends('layouts.main')
@section('content')
<div class="container">
    <h2 class="title">{{ $test->title }}</h2>
    <p>Вы ответили правильно на {{ $score }} из {{ $total }} вопросов!</p>
    <a href="{{ route('tests.index') }}" class="back">← Назад ко всем тестам</a>
</div>
@endsection