@extends('layouts.main')
@section('content')
<div class="container">
    <h2 class="title">{{ $test->title }}</h2>
    <p>{{ $test->description }}</p>

    <h4>Вопросы:</h4>
    @if($test->questions->count())
        <form action="{{ route('tests.check', $test->id) }}" method="POST">
            @csrf

            @foreach ($test->questions as $question)
                <div class="question-block" style="margin-bottom: 20px;">
                    <p><strong>{{ $loop->iteration }}.</strong> {{ $question->question_text }}</p>
                     <div class="answers">
                        @foreach ($question->answers as $answer)
                                                <div>
                                                    <label class="answer-card">
                                                        <input 
                                                            type="radio" 
                                                            name="answers[{{ $question->id }}]" 
                                                            value="{{ $answer->id }}" 
                                                            required
                                                        >
                                                      <span>{{ $answer->answer_text }}</span>
                                                    </label>
                                                </div>
                                            @endforeach
                     </div>
                    
                </div>
            @endforeach
            <button type="submit" class="ready">Отправить ответы</button>
        </form>
        @else
        <p>Нет вопросов для этого теста.</p>
        @endif
        <div class="otstup">
        <a href="{{ route('tests.index') }}" class="ready">← Назад ко всем тестам</a>
        </div>
    
</div>
@endsection