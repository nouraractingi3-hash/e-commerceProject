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

        // ['product' => 4, 'order' => 2]
        $reviewCounts = $user
            ? $user->reviews()
            ->selectRaw('reviewable_type, COUNT(*) as total')
            ->groupBy('reviewable_type')
            ->pluck('total', 'reviewable_type')
            : collect();

        return view('dashboard.index', [
            'user'                => $user,
            'productsCount'       => Product::count(),
            'categoriesCount'     => Category::count(),
            'reviewsCount'        => $reviewCounts->sum(),
        ]);
    }
}
