<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalItems = \App\Models\Item::count();
        $totalCategories = \App\Models\Category::count();
        $totalBorrowings = \App\Models\Borrowing::where('status', 'approved')->count();
        $pendingBorrowings = \App\Models\Borrowing::where('status', 'pending')->count();
        $recentBorrowings = \App\Models\Borrowing::with(['user', 'item'])->latest()->take(10)->get();
        $lowStockItems = \App\Models\Item::where('stock', '<', 5)->get();
        $totalUsers = \App\Models\User::count();

        return view('admin.dashboard', compact(
            'totalItems', 
            'totalCategories', 
            'totalBorrowings', 
            'pendingBorrowings', 
            'recentBorrowings', 
            'lowStockItems', 
            'totalUsers'
        ));
    }
}
