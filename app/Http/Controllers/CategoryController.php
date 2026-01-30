<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('user_id', Auth::id())
            ->where('month', now()->month)
            ->where('year', now()->year)
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'expected_amount' => 'required|numeric',
        ]);

        Category::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'expected_amount' => $request->expected_amount,
            'month' => now()->month,
            'year' => now()->year,
        ]);

        return redirect()->route('categories.index');
    }
}
