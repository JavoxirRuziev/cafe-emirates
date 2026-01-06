<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DishController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q');
        $cat = $request->integer('category');

        $query = Dish::query()->with('category');
        if ($q)   $query->where('name','like',"%{$q}%");
        if ($cat) $query->where('category_id',$cat);

        $dishes = $query->latest()->paginate(12);
        $categories = Category::orderBy('name')->get();

        return view('admin.dishes.index', compact('dishes','categories','q','cat'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.dishes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required','exists:categories,id'],
            'name'        => ['required','string','max:255'],
            'price'       => ['required','integer','min:0'],
            'is_popular'  => ['boolean'],
            'description' => ['nullable','string'],
            'image'       => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ]);

        $data['slug'] = Str::slug($data['name']).'-'.Str::random(4);
        $data['is_popular'] = (bool)($data['is_popular'] ?? false);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('dishes', 's3');
        }

        Dish::create($data);
        return redirect()->route('admin.dishes.index')->with('success','Блюдо создано');
    }

    public function edit(Dish $dish)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.dishes.edit', compact('dish','categories'));
    }

    public function update(Request $request, Dish $dish)
    {
        $data = $request->validate([
            'category_id' => ['required','exists:categories,id'],
            'name'        => ['required','string','max:255'],
            'price'       => ['required','integer','min:0'],
            'is_popular'  => ['boolean'],
            'description' => ['nullable','string'],
            'image'       => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ]);

        $data['is_popular'] = (bool)($data['is_popular'] ?? false);
        $data['slug'] = $dish->slug; // не меняем, чтобы ссылки не ломать

        if ($request->hasFile('image')) {
            if ($dish->image_path) Storage::disk('s3')->delete($dish->image_path);
            $data['image_path'] = $request->file('image')->store('dishes', 's3');
        }

        $dish->update($data);
        return redirect()->route('admin.dishes.index')->with('success','Блюдо обновлено');
    }

    public function destroy(Dish $dish)
    {
        if ($dish->image_path) Storage::disk('s3')->delete($dish->image_path);
        $dish->delete();
        return back()->with('success','Блюдо удалено');
    }
}
