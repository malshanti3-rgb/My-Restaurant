@extends('layouts.app')

@section('title', 'قائمة الطعام')

@section('content')
    <h1 class="mb-3">قائمة الطعام</h1>

    <div class="mb-4 d-flex flex-wrap gap-2">
        <a class="btn btn-outline-success" href="{{ route('meals.index') }}">الكل</a>
        @foreach (['main' => 'رئيسية', 'appetizer' => 'مقبلات', 'dessert' => 'حلويات', 'drink' => 'مشروبات'] as $key => $label)
            <a class="btn btn-outline-success" href="{{ route('meals.category', $key) }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="row g-3">
        @forelse ($meals as $meal)
            <div class="col-md-4">
                <div @class(['card h-100', 'border-success border-3' => $loop->first])>
                    <div class="card-body">
                        <h5 class="card-title">{{ $loop->iteration }}. {{ $meal['name'] }}</h5>
                        @if ($loop->first)
                            <span class="badge bg-success">الأول في القائمة</span>
                        @endif
                        @if ($meal['price'] < 50)
                            <span class="badge bg-danger">عرض خاص</span>
                        @endif
                        <p class="mt-2">السعر: {{ $meal['price'] }} شيكل</p>
                        <a class="btn btn-success" href="{{ route('meals.show', $meal['id']) }}">التفاصيل</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="alert alert-warning">لا يوجد عناصر حالياً</p>
        @endforelse
    </div>
@endsection
