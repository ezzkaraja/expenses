<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use App\Models\MonthlyIncome;

class ExpenseController extends Controller
{
  public function create()
{
    $categories = Category::where('user_id', Auth::id())
        ->where('month', now()->month)
        ->where('year', now()->year)
        ->get();

    return view('expenses.create', compact('categories'));
}


    public function store(Request $request)
{
    
    $request->validate([
        'category_id' => 'required',
        'amount' => 'required|numeric',
    ]);

    $category = Category::findOrFail($request->category_id);

    $spent = $category->expenses()
        ->whereMonth('date', now()->month)
        ->whereYear('date', now()->year)
        ->sum('amount');

    if ($spent + $request->amount > $category->expected_amount) {
        return back()->with('error', 'المصروف تجاوز المبلغ المتوقع للفئة');
    }
$hasIncome = MonthlyIncome::where('user_id', auth()->id())
    ->where('month', now()->month)
    ->where('year', now()->year)
    ->exists();

if (!$hasIncome) {
    return back()->with('error', '⚠️ يجب إدخال الدخل الشهري قبل تسجيل أي مصروف');
}

    Expense::create([
        'user_id' => auth()->id(),
        'category_id' => $request->category_id,
        'amount' => $request->amount,
        'date' => now(),
    ]);

    return redirect()->route('dashboard');
}

}
