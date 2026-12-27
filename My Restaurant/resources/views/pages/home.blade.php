@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <h1>أهلاً بكم في مطعم الزيتونة</h1>
    <p class="lead">أكلات فلسطينية بيتية.</p>
    <a class="btn btn-success" href="{{ route('meals.index') }}">تصفّح قائمة الطعام</a>
@endsection
