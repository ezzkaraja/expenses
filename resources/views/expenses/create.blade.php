@extends('layouts.app')

@section('content')

<div class="card shadow-sm p-4 mx-auto" style="max-width:500px;">
    <h3 class="mb-4 text-center">تسجيل مصروف</h3>

    <form method="POST" action="/expenses/store">
        @csrf
        <div class="mb-3">
            <label>الفئة</label>
            <select name="category_id" class="form-control" required>
                <option disabled selected>اختر الفئة</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>المبلغ</label>
            <input type="number" name="amount" step="0.01"
                   class="form-control" placeholder="أدخل المبلغ" required>
        </div>

        <button class="btn btn-success w-100 shadow-sm">حفظ</button>
    </form>
</div>

@endsection
