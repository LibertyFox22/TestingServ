@extends('layouts.main')
@section('content')
<div class="container">
    <h2 class="title">Все тесты</h2>

    @forelse ($tests as $test)
        <div class="block" @if(!$test->can_attempt) style="opacity: 0.6;" @endif>
            <h3>{{ $test->title }}</h3>
            <p>{{ $test->description }}</p>

            @if(!$test->can_attempt)
                <button class="ready" disabled>Лимит попыток достигнут</button>
                @if($test->attempt_limit)
                    <small>Попытки: {{ $test->attempt_done }} / {{ $test->attempt_limit }}</small>
                @endif
            @else
                <a href="{{ route('tests.show', $test->id) }}" class="ready">Пройти</a>
                @if($test->attempt_limit)
                    <small>Попытки: {{ $test->attempt_done }} / {{ $test->attempt_limit }}</small>
                @endif
            @endif
        </div>

    @empty
        <p>Нет тестов</p>
    @endforelse
</div>
@endsection