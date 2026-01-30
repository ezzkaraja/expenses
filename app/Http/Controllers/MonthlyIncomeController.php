<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MonthlyIncome;
use Illuminate\Support\Facades\Auth;

class MonthlyIncomeController extends Controller
{
    public function create()
    {
        return view('income.create');
    }

   public function store(Request $request)
{
 $request->validate([
    'amount' => 'required|numeric|min:0|max:99999999',
], [
    'amount.max' => '️ قيمة الدخل كبيرة جدًا، الرجاء إدخال رقم منطقي',
]);


    $exists = MonthlyIncome::where('user_id', auth()->id())
        ->where('month', now()->month)
        ->where('year', now()->year)
        ->exists();

    if ($exists) {
        return back()->with('error', 'تم إدخال دخل هذا الشهر مسبقًا');
    }

    MonthlyIncome::create([
        'user_id' => auth()->id(),
        'amount' => $request->amount,
        'month' => now()->month,
        'year' => now()->year,
    ]);

    return redirect()->route('dashboard');
}

}
