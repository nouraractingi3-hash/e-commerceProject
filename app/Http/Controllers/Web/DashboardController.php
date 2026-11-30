<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user(); 

        return view('dashboard.index', [
            'user'            => $user,
            'productsCount'   => Product::count(),
            'categoriesCount' => Category::count(),
            'reviewsCount'    => $user ? $user->reviews()->count() : 0,
            'latestReviews'   => $user
                ? $user->reviews()->with('product')->latest()->take(5)->get()
                : collect(),
        ]);
    }
}
