@extends('layouts.app')

@section('content')

<h3 class="mb-4 text-center">لوحة التحكم</h3>

<div class="row mb-4 g-3">
    <div class="col-md-4">
        <div class="card p-3 text-center border-primary">
            <h5 class="text-primary">الدخل الشهري</h5>
            <p class="fs-4 fw-bold">{{ number_format($income,2) }} ₪</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 text-center border-danger">
            <h5 class="text-danger">المصروفات</h5>
            <p class="fs-4 fw-bold">{{ number_format($expenses,2) }} ₪</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 text-center border-success">
            <h5 class="text-success">المتبقي</h5>
            <p class="fs-4 fw-bold">{{ number_format($income-$expenses,2) }} ₪</p>
        </div>
    </div>
</div>

<div class="alert alert-info text-center">
    💡 يتم احتساب جميع المصروفات والدخل بناءً على <strong>الشهر الحالي</strong>.
</div>

<div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
    <a href="/income/create" class="btn btn-primary btn-lg shadow-sm">إضافة دخل</a>
    <a href="/categories" class="btn btn-secondary btn-lg shadow-sm">الفئات</a>
    <a href="/expenses/create" class="btn btn-success btn-lg shadow-sm">تسجيل مصروف</a>
    <form method="POST" action="{{ route('ai.plan') }}" class="d-inline">
        @csrf
        <button class="btn btn-warning btn-lg shadow-sm"> توليد خطة ذكية</button>
    </form>
</div>

<hr>

<h4 class="mb-3 text-center">تفاصيل الفئات</h4>
<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover align-middle text-center">
        <thead class="table-dark">
            <tr>
                <th>الفئة</th>
                <th>المبلغ المتوقع</th>
                <th>المصروف</th>
                <th>المتبقي</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
                @php $spent = $category->expenses->sum('amount'); @endphp
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ number_format($category->expected_amount,2) }}</td>
                    <td>{{ number_format($spent,2) }}</td>
                    <td>{{ number_format($category->expected_amount-$spent,2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if($aiPlan)
    <div class="card mt-4 p-3 shadow-sm border-warning bg-light">
        <h5 class="text-warning">🤖 الخطة الذكية المقترحة</h5>
        <p style="white-space: pre-line;">{{ $aiPlan->plan_text }}</p>
    </div>
@endif

@endsection
