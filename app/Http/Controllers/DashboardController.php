<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Expense;
use App\Models\Category;
use App\Models\MonthlyIncome;
use App\Models\AiPlan;


class DashboardController extends Controller
{
    public function index()
{
    $userId = auth()->id();
    $month = now()->month;
    $year = now()->year;

    $income = MonthlyIncome::where('user_id', $userId)
        ->where('month', $month)
        ->where('year', $year)
        ->sum('amount');

    $categories = Category::where('user_id', $userId)
        ->where('month', $month)
        ->where('year', $year)
        ->with(['expenses' => function ($q) use ($month, $year) {
            $q->whereMonth('date', $month)
              ->whereYear('date', $year);
        }])
        ->get();

    $expenses = $categories->sum(function ($cat) {
        return $cat->expenses->sum('amount');
    });

    
   
    $aiPlan = AiPlan::where('user_id', $userId)
    ->where('month', $month)
    ->where('year', $year)
    ->latest()
    ->first();
return view('dashboard', compact(
    'income',
    'expenses',
    'categories',
    'aiPlan'
));

}

}