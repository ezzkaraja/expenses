<?php

namespace App\Http\Controllers;

use App\Models\AiPlan;
use App\Models\Category;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class AiPlanController extends Controller
{
    public function generate()
    {
        $userId = auth()->id();
        $month = now()->month;
        $year = now()->year;

        // جلب الفئات
        $categories = Category::where('user_id', $userId)
            ->where('month', $month)
            ->where('year', $year)
            ->get();

        if ($categories->isEmpty()) {
            return back()->with('error', 'لا توجد فئات لهذا الشهر');
        }

        // منع تكرار الخطة
        $exists = AiPlan::where('user_id', $userId)
            ->where('month', $month)
            ->where('year', $year)
            ->exists();

        if ($exists) {
            return back()->with('error', 'تم توليد خطة لهذا الشهر مسبقًا');
        }

        $data = $categories->map(function ($c) {
            return "{$c->name}: {$c->expected_amount}";
        })->implode(", ");

        // 🧠 خطة افتراضية (Fallback)
        $planText = "
📊 خطة صرف شهرية ذكية:
- الالتزام بالمبالغ المحددة لكل فئة
- تقليل المصروفات غير الضرورية
- تخصيص 10% للطوارئ
- مراجعة المصروفات أسبوعيًا
";

        try {
            $response = Http::timeout(10)->post(
                'https://api.puter.com/v1/chat/completions',
                [
                    'model' => 'gpt-4o-mini',
                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => "اقترح خطة صرف شهرية محسنة بناءً على: $data"
                        ]
                    ]
                ]
            );

            if (isset($response['choices'][0]['message']['content'])) {
                $planText = $response['choices'][0]['message']['content'];
            }

        } catch (ConnectionException $e) {
            // تجاهل الخطأ واستخدام الخطة الافتراضية
        }

        AiPlan::create([
            'user_id' => $userId,
            'month' => $month,
            'year' => $year,
            'plan_text' => $planText,
        ]);

        return back()->with('success', 'تم توليد الخطة بنجاح');
    }
}
