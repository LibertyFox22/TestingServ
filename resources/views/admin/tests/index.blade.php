@extends('layouts.main')

@section('content')
<div class="container">
    <h2 class="title">Управление тестами</h2>

    <a href="{{ route('admin.tests.create') }}" class="ready">Добавить тест</a>

    <table class="table table-bordered otstup">
        <thead>
            <tr>
                <th>Название</th>
                <th>Предмет</th>
                <th>Лимит попыток</th>
                <th>Изменить</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tests as $test)
                <tr>
                    <td>{{ $test->title }}</td>
                    <td>{{ $test->subject->name ?? '—' }}</td>
                    <td>{{ $test->attempt_limit ?? 'не ограничено' }}</td>
                    <td>
                        <a href="{{ route('admin.tests.edit', $test->id) }}" class="ready">Редактировать</a>
                        <form action="{{ route('admin.tests.destroy', $test->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Удалить тест {{ $test->title }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection