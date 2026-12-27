@extends('layouts.app')

@section('title', $meal['name'])

@section('content')
    <div class="card">
        <div class="card-body">
            <h1>{{ $meal['name'] }}</h1>
            <p>رقم الوجبة: {{ $meal['id'] }}</p>
            <p>التصنيف: {{ ['main' => 'رئيسية', 'appetizer' => 'مقبلات', 'dessert' => 'حلويات', 'drink' => 'مشروبات'][$meal['category']] }}</p>
            <p>السعر: {{ $meal['price'] }} شيكل</p>
            <p>الوصف: {{ $meal['description'] }}</p>
            <a class="btn btn-secondary" href="{{ route('meals.index') }}">رجوع إلى القائمة</a>
        </div>
    </div>
@endsection
