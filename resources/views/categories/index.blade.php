@extends('layouts.app')

@section('content')

<h3 class="mb-3 text-center">الفئات</h3>

<div class="d-flex justify-content-center mb-3">
    <a href="/categories/create" class="btn btn-primary btn-lg shadow-sm">إضافة فئة</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>الاسم</th>
                <th>المبلغ المتوقع</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ number_format($category->expected_amount,2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
