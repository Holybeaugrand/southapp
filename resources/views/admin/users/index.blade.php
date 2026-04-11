@extends('layouts.app')

@php($showMobileTabBar = false)

@section('content')
    <section class="admin-table-card">
        <x-section-heading title="Manage users" subtitle="Review roles and marketplace activity." />

        <table class="admin-table">
            <thead><tr><th>User</th><th>City</th><th>Listings</th><th>Role</th><th>Update</th></tr></thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->name }}</strong>
                            <div class="text-muted small">{{ $user->email }}</div>
                        </td>
                        <td>{{ $user->city?->name ?? 'N/A' }}</td>
                        <td>{{ $user->listings_count }}</td>
                        <td>{{ ucfirst($user->role) }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="d-flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="role" class="form-select form-select-sm">
                                    <option value="user" @selected($user->role === 'user')>User</option>
                                    <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                </select>
                                <button type="submit" class="btn btn-premium-soft btn-sm">Save</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $users->links() }}</div>
    </section>
@endsection
