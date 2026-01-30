@extends('layouts.app')

@section('content')

<div class="card shadow-sm p-4 mx-auto" style="max-width:500px;">
    <h3 class="mb-4 text-center">إضافة دخل شهري</h3>

    <form method="POST" action="/income/store">
        @csrf
        <div class="mb-3">
            <label>قيمة الدخل</label>
            <input type="number" name="amount" step="0.01" max="99999999"
                   class="form-control" placeholder="أدخل قيمة الدخل" required>
        </div>
        <button class="btn btn-primary w-100 shadow-sm">حفظ</button>
    </form>
</div>

@endsection
