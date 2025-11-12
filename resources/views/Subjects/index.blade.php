@extends('layouts.main')

@section('content')
<div class="container">
 <h2 class="title">Предметы</h2>
    @foreach($subjects as $subject)
    <div class="block">
        <h3>{{ $subject->name }}</h3>
        <div class="otstup">
         <a href="{{  route('subjects.show', $subject->id) }}" class="ready">Посмотреть тесты</a>
        </div>
        </div>
    @endforeach
</div>
@endsection