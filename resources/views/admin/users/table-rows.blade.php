@forelse($users as $user)
    <tr>
        <td>
            {{ $user->name }} - <small style="color: var(--gray-600);">{{ $user->phone }}</small><br>
            @if($user->email)
                <small style="color: var(--gray-600);">{{ $user->email }}</small>
            @else
                <small style="color: var(--gray-600);">{{ $user->role == 'student' ? $user->academic_number : $user->employee_number }}</small>
            @endif
        </td>
        <td>
            @if($user->role == 'student')
                <span class="badge badge-primary">طالب</span>
            @elseif($user->role == 'staff')
                <span class="badge badge-secondary">موظف</span>
            @elseif($user->role == 'admin')
                <span class="badge badge-danger">أدمن رئيسي</span>
            @elseif($user->role == 'sub_admin')
                <span class="badge" style="background: #0284c7; color: white;">أدمن فرعي</span>
            @else
                <span class="badge badge-secondary">{{ $user->role }}</span>
            @endif
        </td>
        <td>{{ $user->academic_number ?? $user->employee_number ?? '-' }}</td>
        <td>
            @if($user->role == 'student')
                {{ $user->major?->name }}<br>
                <small style="color: var(--gray-600);">{{ $user->level?->name }}</small>
            @elseif($user->role == 'staff')
                {{ $user->department?->name }}
            @else
                مسؤول
            @endif
        </td>
        <td>
            @if(!in_array($user->role, ['admin', 'sub_admin']))
                <livewire:increase-decrease-allowed-tools :user="$user" wire:key="allowed-tools-{{ $user->id }}" />
            @else
                -
            @endif
        </td>
        <td>
            @if($user->is_approved)
                <span class="badge badge-success">موافق</span>
            @else
                <span class="badge badge-warning">في الانتظار</span>
            @endif
        </td>
        <td>
            @if(auth()->user()->isAdmin() && $user->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.reset-password', $user) }}" style="display: inline;" onsubmit="return showResetPasswordModal(event, this)">
                    @csrf
                    <button type="submit" class="btn btn-warning" style="padding: 0.5rem 1rem; font-size: 0.875rem; margin-bottom: 0.25rem;">إعادة تعيين كلمة المرور</button>
                </form>
            @endif
            @if(!$user->is_approved)
                <form method="POST" action="{{ route('admin.users.approve', $user) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-success" style="padding: 0.5rem 1rem; font-size: 0.875rem;">موافقة</button>
                </form>
                @if(auth()->user()->isSuperAdmin())
                    <form method="POST" action="{{ route('admin.users.reject', $user) }}" style="display: inline; margin-right: 0.5rem;">
                        @csrf
                        <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.875rem;" onclick="return confirm('سيتم حذف المستخدم نهائياً')">رفض</button>
                    </form>
                @endif
            @else
                @if(auth()->user()->isSuperAdmin() && $user->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.875rem;" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                    </form>
                @else
                    -
                @endif
            @endif
        </td>
    </tr>
@empty
    <tr><td colspan="7" class="text-center">لا يوجد مستخدمين</td></tr>
@endforelse
