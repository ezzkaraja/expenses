<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

<div class="card shadow p-4 text-center" style="max-width: 400px;">
    <h3 class="mb-3"> Expense Tracker</h3>
    <p class="text-muted">
        نظام بسيط لإدارة الدخل والمصروفات الشهرية
    </p>

    <div class="d-grid gap-2 mt-4">
        <a href="{{ route('login') }}" class="btn btn-primary">
            تسجيل الدخول
        </a>

        <a href="{{ route('register') }}" class="btn btn-outline-secondary">
            إنشاء حساب جديد
        </a>
    </div>
</div>

</body>
</html>
