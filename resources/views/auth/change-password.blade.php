<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تغيير كلمة المرور</title>
    @vite(['resources/css/app.css'])
</head>
<body>
    <main class="container" style="max-width: 560px; padding: 3rem 1rem;">
        <div class="card">
            <h1 style="margin-top: 0;">تغيير كلمة المرور</h1>
            <p>تمت إعادة تعيين كلمة مرورك. عيّن كلمة مرور جديدة للمتابعة.</p>

            @if($errors->any())
                <div class="alert" style="background: #fee2e2; color: #991b1b; margin-bottom: 1rem; padding: 0.75rem 1rem; border-radius: 6px;">
                    <ul style="margin: 0; padding-right: 1.25rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.change.update') }}">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label class="form-label" for="password">كلمة المرور الجديدة</label>
                    <input class="form-control" id="password" type="password" name="password" autocomplete="new-password" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">تأكيد كلمة المرور الجديدة</label>
                    <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                </div>
                <button class="btn btn-primary" type="submit">حفظ كلمة المرور والمتابعة</button>
            </form>
        </div>
    </main>
</body>
</html>
