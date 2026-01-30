@extends('layouts.app')

@section('content')

<div class="card shadow-sm p-4 mx-auto" style="max-width:500px;">
    <h3 class="mb-4 text-center">إضافة فئة جديدة</h3>

    <form method="POST" action="/categories/store">
        @csrf
        <div class="mb-3">
            <label>اسم الفئة</label>
            <input type="text" name="name" class="form-control" placeholder="أدخل اسم الفئة" required>
        </div>

        <div class="mb-3">
            <label>المبلغ المتوقع</label>
            <input type="number" name="expected_amount" step="0.01" class="form-control"
                   placeholder="أدخل المبلغ المتوقع" required>
        </div>

        <button class="btn btn-success w-100 shadow-sm">حفظ</button>
    </form>
</div>

@endsection
