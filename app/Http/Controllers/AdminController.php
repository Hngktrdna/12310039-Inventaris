<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Lending;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalCategories = Category::count();
        $totalItems      = Item::count();
        $totalUsers      = User::count();
        $totalLendings   = Lending::whereNull('return_date')->count();
        return view('admin.dashboard', compact('totalCategories', 'totalItems', 'totalUsers', 'totalLendings'));
    }
}
