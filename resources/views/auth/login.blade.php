{{-- Temporary page so the login flow can be tried; replace with the dashboard design. --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>تسجيل الدخول - نبض</title>
</head>
<body>
    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label>البريد الإلكتروني <input type="email" name="email" value="{{ old('email') }}" required></label>
        <label>كلمة المرور <input type="password" name="password" required></label>
        <label><input type="checkbox" name="remember" value="1"> تذكرني</label>
        <button type="submit">دخول</button>
    </form>
</body>
</html>
