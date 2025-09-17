{{-- resources/views/users/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Users - Inventory Management System')

@section('content')
<div class="content-section fade-in">
    <div class="section-header">
        <h2>User Management</h2>
        <p>Manage system users and their access</p>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role ?? 'User' }}</td>
                    <td>{{ $user->created_at->format('Y-m-d') }}</td>
                    <td class="action-buttons">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('users.destroy', $user) }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px;">No users found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($users->hasPages())
        <div style="margin-top: 20px; text-align: center;">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection