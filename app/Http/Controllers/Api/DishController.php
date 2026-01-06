<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DishController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q');
        $category = $request->integer('category');
        $sort = $request->string('sort', 'popular');

        $query = Dish::query()
            ->with('category:id,name,slug')
            ->select('id','category_id','name','slug','price','image_path','is_popular','description');

        if ($q) $query->where('name', 'like', "%$q%");
        if ($category) $query->where('category_id', $category);

        if ($sort === 'price_asc') $query->orderBy('price');
        elseif ($sort === 'price_desc') $query->orderByDesc('price');
        else $query->orderByDesc('is_popular');

        // ВАЖНО: image_url добавим через map
        return $query->paginate(12)->through(function ($dish) {
            $dish->image_url = $dish->image_path
                ? Storage::disk('s3')->url($dish->image_path)
                : null;
            return $dish;
        });
    }

    public function show(Dish $dish)
    {
        $dish->load('category:id,name,slug');
        $dish->image_url = $dish->image_path
            ? Storage::disk('s3')->url($dish->image_path)
            : null;
        return $dish;
    }
}
