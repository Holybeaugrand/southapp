@extends('layouts.admin')
@section('title', 'Manage Users')

@section('content')
<h1 class="mb-4">Manage Users</h1>

<div class="sa-card sa-card-body mb-3">
    <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="q" class="sa-input" placeholder="Search users..." value="{{ request('q') }}" style="max-width:300px;">
        <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Search</button>
    </form>
</div>

<div class="sa-card">
    <div class="table-responsive">
        <table class="sa-table">
            <thead>
                <tr><th>User</th><th>Email</th><th>Role</th><th>Badges</th><th>Listings</th><th>Joined</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $user->avatar_url }}" class="sa-seller-avatar" style="width:32px;height:32px;" alt="">
                                <strong style="font-size:0.8125rem;">{{ $user->name }}</strong>
                            </div>
                        </td>
                        <td style="font-size:0.8125rem;">{{ $user->email }}</td>
                        <td><span class="sa-badge {{ $user->role === 'admin' ? 'sa-badge-red' : 'sa-badge-muted' }}">{{ ucfirst($user->role) }}</span></td>
                        <td>@include('components.user-badges', ['user' => $user, 'size' => 'sm', 'max' => 3])</td>
                        <td style="font-size:0.8125rem;">{{ $user->listings_count }}</td>
                        <td style="font-size:0.75rem;color:var(--sa-text-muted);">{{ $user->created_at->format('M d, Y') }}</td>
                        <td><span class="sa-badge {{ $user->is_active ? 'sa-badge-success' : 'sa-badge-danger' }}">{{ $user->is_active ? 'Active' : 'Disabled' }}</span></td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('admin.users.edit', $user) }}" class="sa-btn sa-btn-ghost sa-btn-xs" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="sa-btn sa-btn-ghost sa-btn-xs" style="font-size:0.75rem;">
                                        {{ $user->is_active ? 'Disable' : 'Enable' }}
                                    </button>
                                </form>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                      onsubmit="return confirm('Delete {{ addslashes($user->name) }}? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="sa-btn sa-btn-ghost sa-btn-xs" style="color:var(--sa-danger);" title="Delete user">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-3 d-flex justify-content-center sa-pagination">
        {{ $users->links('vendor.pagination.bootstrap-5') }}
    </div>
</div>
@endsection
