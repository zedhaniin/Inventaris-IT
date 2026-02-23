<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function landing()
    {
        $totalItems = \App\Models\Item::count();
        $totalCategories = \App\Models\Category::count();
        $totalUsers = \App\Models\User::count();

        return view('student.landing', compact('totalItems', 'totalCategories', 'totalUsers'));
    }

    public function index(\Illuminate\Http\Request $request)
    {
        $query = \App\Models\Item::query();

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('brand', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }

        $items = $query->with('category')->latest()->paginate(12);
        $categories = \App\Models\Category::all();

        return view('student.catalog', compact('items', 'categories'));
    }
    public function createBorrow(\App\Models\Item $item)
    {
        return view('student.borrow', compact('item'));
    }

    public function storeBorrow(Request $request, \App\Models\Item $item)
    {
        $request->validate([
            'amount' => 'required|integer|min:1|max:' . $item->stock,
            'borrow_date' => 'required|date|after_or_equal:today',
            'return_date' => 'required|date|after:borrow_date',
        ]);

        if ($item->stock < $request->amount) {
            return back()->with('error', 'Stok barang tidak mencukupi.');
        }

        \App\Models\Borrowing::create([
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'amount' => $request->amount,
            'borrow_date' => $request->borrow_date,
            'return_date' => $request->return_date,
            'status' => 'pending',
        ]);

        return redirect()->route('history')->with('success', 'Pengajuan peminjaman berhasil dikirim. Menunggu persetujuan admin.');
    }

    public function history()
    {
        $borrowings = \App\Models\Borrowing::where('user_id', auth()->id())->with('item')->latest()->paginate(10);
        return view('student.history', compact('borrowings'));
    }
}
