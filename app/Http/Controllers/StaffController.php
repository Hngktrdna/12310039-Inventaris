<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Lending;

class StaffController extends Controller
{
    public function dashboard()
    {
        $totalItems    = Item::count();
        $activelendings = Lending::whereNull('return_date')->count();
        return view('staff.dashboard', compact('totalItems', 'activelendings'));
    }
}
