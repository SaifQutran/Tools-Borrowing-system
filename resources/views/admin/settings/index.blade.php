<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الإعدادات</title>
    @vite(['resources/css/app.css'])
</head>
<body>
    @include('admin.nav')

    <div class="container" style="padding: 2rem 1rem;">
        <h1 class="mb-3">إعدادات النظام</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert" style="background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; margin-bottom: 1rem; padding: 0.75rem 1rem; border-radius: 6px;">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert" style="background: #fee2e2; color: #991b1b; border: 1px solid #fecaca;">{{ $errors->first() }}</div>
        @endif

        <div class="card">
            <div class="card-header">نافذة تفاصيل طلب الاستعارة</div>
            <form method="POST" action="{{ route('admin.settings.loan-details-popup.update') }}">
                @csrf
                <input type="hidden" name="enabled" value="0">
                <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                    <input type="checkbox" name="enabled" value="1" {{ $loanDetailsPopupEnabled ? 'checked' : '' }} style="width: 1.15rem; height: 1.15rem;">
                    <span>تشغيل نافذة تفاصيل طلب الاستعارة للمستخدمين</span>
                </label>
                <button type="submit" class="btn btn-primary mt-2">حفظ الإعداد</button>
            </form>
        </div>

        <div class="card" style="margin-top: 1rem;">
            <div class="card-header">النسخ الاحتياطي لقاعدة البيانات</div>
            <p>إنشاء نسخة من قاعدة البيانات على سطح المكتب باسم <strong>نسخة احتياطية.sqlite</strong>. يتم تحديث النسخة تلقائياً مرة أسبوعياً.</p>
            <form method="POST" action="{{ route('admin.settings.backup') }}">
                @csrf
                <button type="submit" class="btn btn-primary">إنشاء نسخة احتياطية الآن</button>
            </form>
        </div>

        <div class="grid grid-2">
            <!-- Majors -->
            <div class="card">
                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem;">
                    <span>التخصصات</span>
                    <form method="POST" action="{{ route('admin.settings.import', 'majors') }}" enctype="multipart/form-data">
                        @csrf
                        <label class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.875rem; cursor: pointer;">
                            استيراد Excel
                            <input type="file" name="settings_file" accept=".xlsx,.csv" required style="display: none;" onchange="this.form.submit()">
                        </label>
                    </form>
                </div>
                <form method="POST" action="{{ route('admin.settings.majors.store') }}" class="mb-3">
                    @csrf
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="text" name="name" class="form-control" placeholder="إضافة تخصص جديد" required>
                        <button type="submit" class="btn btn-primary">إضافة</button>
                    </div>
                </form>
                <ul style="list-style: none; padding: 0; max-height: 11rem; overflow-y: auto;">
                    @foreach($majors as $major)
                        <li style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem; border-bottom: 1px solid var(--gray-200);">
                            <span>{{ $major->name }}</span>
                            @if(auth()->user()->isSuperAdmin())
                                <form method="POST" action="{{ route('admin.settings.majors.delete', $major) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">حذف</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Levels -->
            <div class="card">
                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem;">
                    <span>المستويات الدراسية</span>
                    <form method="POST" action="{{ route('admin.settings.import', 'levels') }}" enctype="multipart/form-data">
                        @csrf
                        <label class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.875rem; cursor: pointer;">
                            استيراد Excel
                            <input type="file" name="settings_file" accept=".xlsx,.csv" required style="display: none;" onchange="this.form.submit()">
                        </label>
                    </form>
                </div>
                <form method="POST" action="{{ route('admin.settings.levels.store') }}" class="mb-3">
                    @csrf
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="text" name="name" class="form-control" placeholder="إضافة مستوى جديد" required>
                        <button type="submit" class="btn btn-primary">إضافة</button>
                    </div>
                </form>
                <ul style="list-style: none; padding: 0; max-height: 11rem; overflow-y: auto;">
                    @foreach($levels as $level)
                        <li style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem; border-bottom: 1px solid var(--gray-200);">
                            <span>{{ $level->name }}</span>
                            @if(auth()->user()->isSuperAdmin())
                                <form method="POST" action="{{ route('admin.settings.levels.delete', $level) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">حذف</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Departments -->
            <div class="card">
                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem;">
                    <span>الأقسام</span>
                    <form method="POST" action="{{ route('admin.settings.import', 'departments') }}" enctype="multipart/form-data">
                        @csrf
                        <label class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.875rem; cursor: pointer;">
                            استيراد Excel
                            <input type="file" name="settings_file" accept=".xlsx,.csv" required style="display: none;" onchange="this.form.submit()">
                        </label>
                    </form>
                </div>
                <form method="POST" action="{{ route('admin.settings.departments.store') }}" class="mb-3">
                    @csrf
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="text" name="name" class="form-control" placeholder="إضافة قسم جديد" required>
                        <button type="submit" class="btn btn-primary">إضافة</button>
                    </div>
                </form>
                <ul style="list-style: none; padding: 0; max-height: 11rem; overflow-y: auto;">
                    @foreach($departments as $dept)
                        <li style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem; border-bottom: 1px solid var(--gray-200);">
                            <span>{{ $dept->name }}</span>
                            @if(auth()->user()->isSuperAdmin())
                                <form method="POST" action="{{ route('admin.settings.departments.delete', $dept) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">حذف</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Tool Types -->
            <div class="card">
                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem;">
                    <span>أنواع الأدوات</span>
                    <form method="POST" action="{{ route('admin.settings.import', 'tool-types') }}" enctype="multipart/form-data">
                        @csrf
                        <label class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.875rem; cursor: pointer;">
                            استيراد Excel
                            <input type="file" name="settings_file" accept=".xlsx,.csv" required style="display: none;" onchange="this.form.submit()">
                        </label>
                    </form>
                </div>
                <form method="POST" action="{{ route('admin.settings.tool-types.store') }}" class="mb-3">
                    @csrf
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="text" name="name" class="form-control" placeholder="إضافة نوع جديد" required>
                        <input type="text" name="shortcut" class="form-control" placeholder="كود" maxlength="10" required style="max-width: 140px;">
                        <button type="submit" class="btn btn-primary">إضافة</button>
                    </div>
                </form>
                <ul style="list-style: none; padding: 0; max-height: 11rem; overflow-y: auto;">
                    @foreach($toolTypes as $type)
                        <li style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem; border-bottom: 1px solid var(--gray-200);">
                            <span>{{ $type->name }} - {{ $type->shortcut }}</span>
                            @if(auth()->user()->isSuperAdmin())
                                <form method="POST" action="{{ route('admin.settings.tool-types.delete', $type) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">حذف</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Halls -->
            <div class="card">
                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem;">
                    <span>القاعات</span>
                    <form method="POST" action="{{ route('admin.settings.import', 'halls') }}" enctype="multipart/form-data">
                        @csrf
                        <label class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.875rem; cursor: pointer;">
                            استيراد Excel
                            <input type="file" name="settings_file" accept=".xlsx,.csv" required style="display: none;" onchange="this.form.submit()">
                        </label>
                    </form>
                </div>
                <form method="POST" action="{{ route('admin.settings.halls.store') }}" class="mb-3">
                    @csrf
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="text" name="name" class="form-control" placeholder="إضافة قاعة جديدة" required>
                        <button type="submit" class="btn btn-primary">إضافة</button>
                    </div>
                </form>
                <ul style="list-style: none; padding: 0; max-height: 11rem; overflow-y: auto;">
                    @foreach($halls as $hall)
                        <li style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem; border-bottom: 1px solid var(--gray-200);">
                            <span>{{ $hall->name }}</span>
                            @if(auth()->user()->isSuperAdmin())
                                <form method="POST" action="{{ route('admin.settings.halls.delete', $hall) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">حذف</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Loan Detail Keys -->
            <div class="card">
                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem;">
                    <span>حقول تفاصيل الطلب</span>
                    <form method="POST" action="{{ route('admin.settings.import', 'loan-detail-keys') }}" enctype="multipart/form-data">
                        @csrf
                        <label class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.875rem; cursor: pointer;">
                            استيراد Excel
                            <input type="file" name="settings_file" accept=".xlsx,.csv" required style="display: none;" onchange="this.form.submit()">
                        </label>
                    </form>
                </div>
                <form method="POST" action="{{ route('admin.settings.loan-detail-keys.store') }}" class="mb-3">
                    @csrf
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="text" name="name" class="form-control" placeholder="إضافة حقل جديد" required>
                        <select name="value_type" class="form-control" required style="max-width: 140px;">
                            <option value="text">نص</option>
                            <option value="number">رقم</option>
                            <option value="hall">قاعة</option>
                        </select>
                        <button type="submit" class="btn btn-primary">إضافة</button>
                    </div>
                </form>
                <ul style="list-style: none; padding: 0; max-height: 11rem; overflow-y: auto;">
                    @foreach($loanDetailKeys as $key)
                        <li style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem; border-bottom: 1px solid var(--gray-200);">
                            <span>{{ $key->name }} - {{ $key->value_type === 'hall' ? 'قاعة' : 'نص' }}</span>
                            @if(auth()->user()->isSuperAdmin())
                                <form method="POST" action="{{ route('admin.settings.loan-detail-keys.delete', $key) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">حذف</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
