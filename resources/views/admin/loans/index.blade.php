<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الطلبات</title>
    @vite(['resources/css/app.css'])
</head>
<body>
    @include('admin.nav')

    <div class="container" style="padding: 2rem 1rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap;">
            <h1 class="mb-3">طلبات الاستعارة</h1>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <div id="liveIndicator" style="width: 10px; height: 10px; border-radius: 50%; background: var(--success); box-shadow: 0 0 8px var(--success);"></div>
                    <span style="font-size: 0.875rem; color: var(--gray-600);">مباشر</span>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card mb-3" style="background: var(--gray-50);">
            <form id="loanFilterForm" method="GET" style="display: flex; gap: 1rem; align-items: end; flex-wrap: wrap;">
                <div class="form-group" style="margin: 0; flex: 1; min-width: 150px;">
                    <label class="form-label">تصفية حسب الحالة</label>
                    <select name="status" class="form-control" id="statusFilter">
                        <option value="">الكل</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>موافق عليه</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>مرفوض</option>
                        <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>تم الإرجاع</option>
                    </select>   
                </div>
                <div class="form-group" style="margin: 0; flex: 1; min-width: 150px;">
                    <label class="form-label">اسم المستعير</label>
                    <input type="text" name="name" class="form-control" id="nameFilter" placeholder="بحث بالاسم..." value="{{ request('name') }}">
                </div>
                <div class="form-group" style="margin: 0; flex: 1; min-width: 140px;">
                    <label class="form-label">من تاريخ</label>
                    <input type="date" name="from_date" class="form-control" id="fromDateFilter" value="{{ request('from_date') }}">
                </div>
                <div class="form-group" style="margin: 0; flex: 1; min-width: 140px;">
                    <label class="form-label">إلى تاريخ</label>
                    <input type="date" name="to_date" class="form-control" id="toDateFilter" value="{{ request('to_date') }}">
                </div>
                <div class="form-group" style="margin: 0; flex: 1; min-width: 180px;">
                    <label class="form-label">تصفية حسب الأداة</label>
                    <input type="text" 
                           name="tool_name" 
                           class="form-control" 
                           id="toolFilter" 
                           list="toolsList" 
                           placeholder="ابحث عن أداة..." 
                           value="{{ request('tool_name') }}" 
                           autocomplete="off">
                    <datalist id="toolsList">
                        @foreach($tools as $tool)
                            <option value="{{ $tool->name }}"></option>
                        @endforeach
                    </datalist>
                </div>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <button type="submit" class="btn btn-primary">تصفية</button>
                    <a href="{{ route('admin.loans.export', request()->query()) }}" class="btn btn-success" style="display: inline-flex; align-items: center; gap: 0.35rem; text-decoration: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M5.884 6.68a.5.5 0 1 0-.768.64L7.349 10l-2.233 2.68a.5.5 0 0 0 .768.64L8 10.681l2.116 2.639a.5.5 0 0 0 .768-.64L8.651 10l2.233-2.68a.5.5 0 0 0-.768-.64L8 9.319 5.884 6.68z"/>
                            <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 1.5v3A1.5 1.5 0 0 0 11 6h3s.001 7.625 0 8a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5z"/>
                        </svg>
                        تصدير Excel
                    </a>
                    @if(request()->filled('status') || request()->filled('name') || request()->filled('from_date') || request()->filled('to_date') || request()->filled('tool_name'))
                        <a href="{{ route('admin.loans.index') }}" class="btn btn-outline">إلغاء التصفية</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>المستخدم</th>
                            <th>الأداة</th>
                            <th>تاريخ الطلب</th>
                            <th>التفاصيل</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="loansTableBody">
                        @include('admin.loans.table-rows')
                    </tbody>
                </table>
            </div>
        </div>

        <div class="m-3">{{ $loans->links() }}</div>
    </div>

    <script>
        let lastFetchTime = Date.now();
        
        // Fetch new data every 5 seconds
        setInterval(fetchLoans, 5000);

        function fetchLoans() {
            const urlParams = new URLSearchParams(window.location.search);
            const params = urlParams.toString();
            const url = '{{ route("admin.loans.data") }}' + (params ? '?' + params : '');
            
            // Pulse the indicator
            const indicator = document.getElementById('liveIndicator');
            indicator.style.opacity = '0.3';
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    // Update table body
                    document.getElementById('loansTableBody').innerHTML = data.html;
                    
                    // Reset indicator
                    indicator.style.opacity = '1';
                    lastFetchTime = Date.now();
                })
                .catch(error => {
                    console.error('Error fetching loans:', error);
                    indicator.style.background = 'var(--danger)';
                    indicator.style.boxShadow = '0 0 8px var(--danger)';
                });
        }
    </script>
</body>
</html>
