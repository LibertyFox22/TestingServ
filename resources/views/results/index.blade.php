@extends('layouts.main')

@section('content')
<div class="container">
    <h2 class="title">Мои результаты</h2>

    @if($results->isEmpty())
        <p>Вы ещё не прошли ни один тест.</p>
    @else
        <table class="table table-bordered text-center align-middle">
    <thead>
        <tr>
            <th>Тест</th>
            <th>Правильных ответов</th>
            <th>Процент</th>
            <th>Оценка</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($results as $result)
        <tr class="{{ $result->rowClass }}">
            <td>{{ $result->test->title }}</td>
            <td>{{ $result->score }} / {{ $result->total }}</td>
            <td>{{ $result->percentage }}%</td>
            <td><strong>{{ $result->grade }}</strong></td>
        </tr>
    @endforeach
</tbody>
</table>
    @endif
</div>
@endsection