@extends('layouts.main')

@section('content')
 <div class="container">
 <h2 class="title">Тесты по предмету: {{ $subject->name }}</h2>

@forelse ($tests as $test) 
            @php
            $can_attempt = true;
            $attempts_done = 0;

            if (Auth::check()) {
                $attempts_done = $test->results->where('user_id', Auth::id())->count();
                $can_attempt = is_null($test->attempt_limit) || $attempts_done < $test->attempt_limit;
            }
            @endphp
        <div class="block" @if(Auth::check() && !$can_attempt) style="opacity: 0.6;" @endif>
            <h3>{{ $test->title }}</h3>
            <p>{{ $test->description }}</p>

            @if(Auth::check() && !$can_attempt)
                <button class="ready" disabled>Лимит попыток достигнут</button>
                @if($test->attempt_limit)
                    <small>Попытки: {{ $attempts_done }} / {{ $test->attempt_limit }}</small>
                @endif
            @else
                <a href="{{ route('tests.show', $test->id) }}" class="ready">Пройти</a>
                @if($test->attempt_limit)
                    <small>Попытки: {{ $attempts_done }} / {{ $test->attempt_limit }}</small>
                @endif
            @endif
        </div>

            @empty 
            <p>Нет тестов</p>
            @endforelse
</div>
@endsection