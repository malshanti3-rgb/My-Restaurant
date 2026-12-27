<?php

namespace App\Http\Controllers;

class MealController extends Controller
{
    // بيانات الوجبات (بدون قاعدة بيانات)
    private function meals(): array
    {
        return [
            ['id' => 1, 'name' => 'مسخّن', 'category' => 'main', 'price' => 60, 'description' => 'دجاج مع البصل والسماق وزيت الزيتون على خبز الطابون.'],
            ['id' => 2, 'name' => 'مقلوبة', 'category' => 'main', 'price' => 55, 'description' => 'أرز مع الدجاج والباذنجان.'],
            ['id' => 3, 'name' => 'حمّص', 'category' => 'appetizer', 'price' => 12, 'description' => 'حمّص بالطحينة وزيت الزيتون.'],
            ['id' => 4, 'name' => 'فتوش', 'category' => 'appetizer', 'price' => 15, 'description' => 'خضار طازجة مع خبز محمّص ودبس الرمان.'],
            ['id' => 5, 'name' => 'كنافة', 'category' => 'dessert', 'price' => 20, 'description' => 'كنافة بالجبنة والقطر.'],
            ['id' => 6, 'name' => 'عصير ليمون', 'category' => 'drink', 'price' => 10, 'description' => 'ليمون طازج بالنعناع.'],
        ];
    }

    public function index()
    {
        return view('meals.index', ['meals' => $this->meals()]);
    }

    public function show(string $id)
    {
        $meal = collect($this->meals())->firstWhere('id', (int) $id);

        if (! $meal) {
            abort(404);
        }

        return view('meals.show', compact('meal'));
    }

    // المطلب الإضافي: فلترة حسب التصنيف
    public function category(string $name)
    {
        $meals = collect($this->meals())->where('category', $name)->values()->all();

        return view('meals.index', compact('meals'));
    }
}
