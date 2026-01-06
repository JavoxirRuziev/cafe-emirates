<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Illuminate\Http\Request;
use App\Models\Category;

class MenuController extends Controller
{
    public function index(Request $request){
        $q = $request->string('q');
        $category = $request->integer('category');
        $sort = $request->string('sort', 'popular');


        $query = Dish::query()->with('category');
        if ($q) $query->where('name','like',"%$q%");
        if ($category) $query->where('category_id',$category);
        if ($sort==='price_asc') $query->orderBy('price');
        elseif ($sort==='price_desc') $query->orderByDesc('price');
        else $query->orderByDesc('is_popular');


        return view('pages.menu.index', [
            'dishes' => $query->paginate(12),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
