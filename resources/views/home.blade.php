@extends('layouts.main')

@section('content')

<div class="container">
    <section class="hero">
        <h2>Добро пожаловать в Testify!</h2>
        <p>Testify — это удобный сервис для прохождения тестов по различным предметам. Вы можете проверить свои знания, увидеть результаты и улучшать навыки. Все тесты подготовлены администрацией сайта и регулярно обновляются.</p>

        <h3>Доступные предметы:</h3>
        <div class="subjects">
            <div class="subject">Анатомия</div>
            <div class="subject">Биология</div>
            <div class="subject">Биохимия</div>
            <div class="subject">Неврология</div>
            <div class="subject">Пропедевтика</div>
            <div class="subject">Патфиз</div>
            <div class="subject">Гистология</div>
        </div>

        <a href="{{ route('tests.index') }}" class="ready">Пройти тест</a>
    </section>
@endsection
