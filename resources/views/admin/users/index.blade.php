<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المستخدمين</title>
    @vite(['resources/css/app.css'])
    @livewireStyles
</head>
<body>
    @include('admin.nav')

    <div class="container" style="padding: 2rem 1rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 1rem;">
            <h1 style="margin: 0;">إدارة المستخدمين</h1>
            <div style="display: flex; align-items: center; gap: 1rem;">
                @if(auth()->user()->isSuperAdmin())
                    <button type="button" onclick="toggleAddAdminForm()" class="btn btn-primary">
                        + إضافة مسؤول جديد
                    </button>
                @endif
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <div id="liveIndicator" style="width: 10px; height: 10px; border-radius: 50%; background: var(--success); box-shadow: 0 0 8px var(--success);"></div>
                    <span style="font-size: 0.875rem; color: var(--gray-600);">مباشر</span>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert" style="background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; margin-bottom: 1rem; padding: 0.75rem 1rem; border-radius: 6px;">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert" style="background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; margin-bottom: 1rem; padding: 0.75rem 1rem; border-radius: 6px;">
                <ul style="margin: 0; padding-right: 1.25rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(auth()->user()->isSuperAdmin())
            <div id="addAdminCard" class="card mb-3" style="display: {{ $errors->any() ? 'block' : 'none' }}; background: #f8fafc; border: 1px solid #cbd5e1;">
                <h3 class="mb-3" style="font-size: 1.1rem; color: var(--primary);">إضافة مسؤول جديد (أدمن رئيسي / أدمن فرعي)</h3>
                <form method="POST" action="{{ route('admin.users.store-admin') }}">
                    @csrf
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
                        <div class="form-group" style="margin: 0;">
                            <label class="form-label">الاسم الكامل <span style="color:red;">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="اسم المسؤول..." value="{{ old('name') }}" required>
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <label class="form-label">البريد الإلكتروني <span style="color:red;">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="admin@example.com" value="{{ old('email') }}" required>
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <label class="form-label">رقم الهاتف <span style="color:red;">*</span></label>
                            <input type="text" name="phone" class="form-control" placeholder="05XXXXXXXX" value="{{ old('phone') }}" required>
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <label class="form-label">كلمة المرور <span style="color:red;">*</span></label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <label class="form-label">نوع الصلاحية <span style="color:red;">*</span></label>
                            <select name="role" class="form-control" required>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>أدمن رئيسي (صلاحيات كاملة + حذف)</option>
                                <option value="sub_admin" {{ old('role') == 'sub_admin' ? 'selected' : '' }}>أدمن فرعي (إدارة بدون حذف)</option>
                            </select>
                        </div>
                    </div>
                    <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                        <button type="button" onclick="toggleAddAdminForm()" class="btn btn-outline">إلغاء</button>
                        <button type="submit" class="btn btn-primary">حفظ المسؤول</button>
                    </div>
                </form>
            </div>
        @endif

        <div class="card mb-3" style="background: var(--gray-50);">
            <form method="GET" style="display: flex; gap: 1rem; align-items: end; flex-wrap: wrap;">
                <div class="form-group" style="margin: 0; flex: 1; min-width: 150px;">
                    <label class="form-label">نوع المستخدم</label>
                    <select name="role" class="form-control" id="roleFilter">
                        <option value="">الكل</option>
                        <option value="student" {{ request('role') == 'student' ? 'selected' : '' }}>طالب</option>
                        <option value="staff" {{ request('role') == 'staff' ? 'selected' : '' }}>موظف</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>أدمن رئيسي</option>
                        <option value="sub_admin" {{ request('role') == 'sub_admin' ? 'selected' : '' }}>أدمن فرعي</option>
                    </select>
                </div>
                <div class="form-group" style="margin: 0; flex: 1; min-width: 150px;">
                    <label class="form-label">حالة الموافقة</label>
                    <select name="approved" class="form-control" id="approvedFilter">
                        <option value="">الكل</option>
                        <option value="1" {{ request('approved') == '1' ? 'selected' : '' }}>موافق عليه</option>
                        <option value="0" {{ request('approved') == '0' ? 'selected' : '' }}>في الانتظار</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">تصفية</button>
            </form>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>النوع</th>
                            <th>الرقم</th>
                            <th>التفاصيل</th>
                            <th>الأدوات المسموح بها</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                        @include('admin.users.table-rows')
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">{{ $users->links() }}</div>
    </div>

    <div id="resetPasswordModal" class="modal" role="dialog" aria-modal="true" aria-labelledby="resetPasswordTitle" aria-hidden="true">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="resetPasswordTitle">تأكيد إعادة تعيين كلمة المرور</h3>
                <button type="button" class="modal-close" onclick="closeResetPasswordModal()" aria-label="إغلاق">&times;</button>
            </div>
            <div class="modal-body">
                <p>سيتم تعيين كلمة مرور المستخدم إلى <strong>0000</strong>، وسيُطلب منه تغييرها عند تسجيل الدخول.</p>
                <p id="resetPasswordUserName" style="font-weight: 600;"></p>
            </div>
            <div class="modal-footer" style="display: flex; justify-content: center; gap: 0.75rem;">
                <button type="button" class="btn btn-outline" onclick="closeResetPasswordModal()">إلغاء</button>
                <button type="button" class="btn btn-warning" onclick="confirmResetPassword()">تأكيد إعادة التعيين</button>
            </div>
        </div>
    </div>

    <script>
        let resetPasswordForm = null;

        function showResetPasswordModal(event, form) {
            event.preventDefault();
            resetPasswordForm = form;
            const row = form.closest('tr');
            document.getElementById('resetPasswordUserName').textContent = row?.querySelector('td')?.textContent.trim() || '';

            const modal = document.getElementById('resetPasswordModal');
            modal.classList.add('active');
            modal.setAttribute('aria-hidden', 'false');
            return false;
        }

        function closeResetPasswordModal() {
            const modal = document.getElementById('resetPasswordModal');
            modal.classList.remove('active');
            modal.setAttribute('aria-hidden', 'true');
            resetPasswordForm = null;
        }

        function confirmResetPassword() {
            if (resetPasswordForm) resetPasswordForm.submit();
        }

        document.getElementById('resetPasswordModal').addEventListener('click', function (event) {
            if (event.target === this) closeResetPasswordModal();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeResetPasswordModal();
        });

        function toggleAddAdminForm() {
            const card = document.getElementById('addAdminCard');
            if (card) {
                card.style.display = card.style.display === 'none' ? 'block' : 'none';
            }
        }

        let lastFetchTime = Date.now();
        
        // Fetch new data every 5 seconds using applied URL parameters
        setInterval(fetchUsers, 5000);

        function fetchUsers() {
            if (resetPasswordForm) return;

            const urlParams = new URLSearchParams(window.location.search);
            const params = urlParams.toString();
            const url = '{{ route("admin.users.data") }}' + (params ? '?' + params : '');
            
            // Pulse the indicator
            const indicator = document.getElementById('liveIndicator');
            if (indicator) indicator.style.opacity = '0.3';
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    // Update table body
                    const tableBody = document.getElementById('usersTableBody');
                    if (tableBody) tableBody.innerHTML = data.html;

                    if (window.Livewire) {
                        if (typeof window.Livewire.rescan === 'function') {
                            window.Livewire.rescan(tableBody);
                        } else if (typeof window.Livewire.initTree === 'function') {
                            window.Livewire.initTree(tableBody);
                        }
                    }
                    
                    // Reset indicator
                    if (indicator) indicator.style.opacity = '1';
                    lastFetchTime = Date.now();
                })
                .catch(error => {
                    console.error('Error fetching users:', error);
                    if (indicator) {
                        indicator.style.background = 'var(--danger)';
                        indicator.style.boxShadow = '0 0 8px var(--danger)';
                    }
                });
        }
    </script>
    @livewireScripts
</body>
</html>
