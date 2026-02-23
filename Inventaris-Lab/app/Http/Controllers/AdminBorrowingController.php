<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminBorrowingController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Borrowing::with(['user', 'item'])->latest();

        if ($request->search) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            })->orWhereHas('item', function($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            });
        }

        $borrowings = $query->paginate(10);
        return view('admin.borrowings.index', compact('borrowings'));
    }

    public function approve(\App\Models\Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Status peminjaman tidak valid.');
        }

        $item = $borrowing->item;

        if ($item->stock < $borrowing->amount) {
            return back()->with('error', 'Stok barang tidak mencukupi.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($borrowing, $item) {
            $item->decrement('stock', $borrowing->amount);
            $borrowing->update(['status' => 'approved']);
        });

        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject(\App\Models\Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Status peminjaman tidak valid.');
        }

        $borrowing->update(['status' => 'rejected']);

        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function returnItem(\App\Models\Borrowing $borrowing)
    {
        if ($borrowing->status !== 'approved') {
            return back()->with('error', 'Hanya peminjaman aktif yang bisa dikembalikan.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($borrowing) {
            $borrowing->item->increment('stock', $borrowing->amount);
            $borrowing->update(['status' => 'returned']);
        });

        return back()->with('success', 'Barang berhasil dikembalikan.');
    }
}
