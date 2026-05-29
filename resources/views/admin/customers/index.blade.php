@extends('admin.layouts.app')

@section('title', 'Manajemen Customer')

@section('content')
    <h2 style="margin-bottom: 1.5rem;">Daftar Customer</h2>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Bergabung</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $customer)
            <tr>
                <td>{{ $customer->id }}</td>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->email }}</td>
                <td>{{ $customer->phone ?? '-' }}</td>
                <td>{{ $customer->created_at->format('d/m/Y') }}</td>
                <td>
                    <button onclick="showResetPassword({{ $customer->id }}, '{{ $customer->name }}')" class="btn-edit">
                        <i class="fas fa-key"></i> Reset Password
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">Belum ada customer</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 1rem;">
        {{ $customers->links() }}
    </div>

    <!-- Modal Reset Password -->
    <div id="resetPasswordModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; justify-content: center; align-items: center;">
        <div style="background: linear-gradient(135deg,#12121a,#0d0d15); border-radius: 24px; padding: 2rem; max-width: 400px; width: 90%;">
            <h3 style="margin-bottom: 1rem;">Reset Password Customer</h3>
            <form id="resetPasswordForm" method="POST">
                @csrf
                @method('POST')
                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required>
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <button type="submit" class="btn-primary">Reset Password</button>
                    <button type="button" onclick="closeModal()" style="background: rgba(156,108,197,0.2); border: 1px solid rgba(156,108,197,0.5); padding: 0.6rem 1.2rem; border-radius: 8px; color: #c77dff; cursor: pointer;">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showResetPassword(customerId, customerName) {
            const modal = document.getElementById('resetPasswordModal');
            const form = document.getElementById('resetPasswordForm');
            form.action = '/admin/customers/' + customerId + '/reset-password';
            modal.style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('resetPasswordModal').style.display = 'none';
        }
    </script>
@endsection