@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
<div class="row">
    <!-- Add User Form -->
    <div class="col-md-4">
        <div class="glass-card p-4">
            <h5 class="fw-bold mb-1"><i class="fa-solid fa-user-plus me-2 text-primary"></i>Add New User</h5>
            <p class="text-muted small mb-4">Only admins can create accounts.</p>
            <form method="POST" action="/users">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-medium">Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Dr. Juan dela Cruz" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="e.g. juan@hospital.com" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-medium">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Staff / User</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa-solid fa-plus me-2"></i>Create User
                </button>
            </form>
        </div>
    </div>

    <!-- Users List -->
    <div class="col-md-8">
        <div class="glass-card p-4">
            <h5 class="fw-bold mb-4"><i class="fa-solid fa-users me-2 text-primary"></i>All Users</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-2">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                    <span class="fw-medium">{{ $user->name }}</span>
                                    @if($user->id === auth()->id())
                                        <span class="badge bg-secondary ms-2 small">You</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-muted">{{ $user->email }}</td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge rounded-pill bg-danger px-3 py-2"><i class="fa-solid fa-shield-halved me-1"></i>Admin</span>
                                @else
                                    <span class="badge rounded-pill bg-primary px-3 py-2"><i class="fa-solid fa-user me-1"></i>Staff</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $user->created_at->format('M d, Y') }}</td>
                            <td>
                                @if($user->id !== auth()->id())
                                <form method="POST" action="/users/{{ $user->id }}" onsubmit="return confirm('Delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No users found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 34px; height: 34px;
    background: linear-gradient(135deg, #2563EB, #1D4ED8);
    border-radius: 50%;
    color: white;
    font-weight: 700;
    font-size: 0.85rem;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
</style>
@endsection
