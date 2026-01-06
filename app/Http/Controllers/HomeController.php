<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // данные для главной
        $popular = Dish::where('is_popular', true)->take(6)->get();

        // заглушки (если еще нет таблиц/данных — можно оставить пустыми)
        $reviews = collect([
            (object)['name'=>'Алексей','stars'=>5,'text'=>'Очень вкусно и быстро!','avatar_url'=>asset('images/user.png')],
            (object)['name'=>'София','stars'=>5,'text'=>'Уютно, плов как дома.','avatar_url'=>asset('images/user.png')],
        ]);

        $gallery = collect([
            asset('images/кафе2.jpg'),
            asset('images/кафе3.jpg'),
            asset('images/кафе4.jpg'),
        ]);

        return view('pages.home', compact('popular','reviews','gallery'));
    }
}
