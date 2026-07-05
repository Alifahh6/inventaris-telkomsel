@extends('layouts.app')
@section('title', 'Manajemen User & Role')
@section('subtitle', 'Khusus Admin - Kelola akun dan hak akses pengguna')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
        <h3 class="font-bold text-gray-900 mb-4">Tambah Pengguna</h3>
        <form method="POST" action="{{ route('users.store') }}" class="space-y-3">
            @csrf
            <input type="text" name="name" placeholder="Nama Lengkap" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
            <input type="email" name="email" placeholder="Email" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
            <input type="password" name="password" placeholder="Password" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
            <select name="role_id" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
                <option value="">Pilih Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}">{{ $role->label }}</option>
                @endforeach
            </select>
            <button class="w-full bg-red-600 hover:bg-red-700 text-white py-2.5 rounded-lg text-sm font-semibold">Tambah</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-900 mb-4">Daftar Pengguna</h3>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 border-b border-gray-100">
                    <th class="py-2 pr-4">Nama</th>
                    <th class="py-2 pr-4">Email</th>
                    <th class="py-2 pr-4">Role</th>
                    <th class="py-2 pr-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="border-b border-gray-50">
                    <td class="py-3 pr-4 font-medium">{{ $user->name }}</td>
                    <td class="py-3 pr-4 text-gray-500">{{ $user->email }}</td>
                    <td class="py-3 pr-4">
                        <form method="POST" action="{{ route('users.update', $user) }}" class="flex items-center gap-2">
                            @csrf @method('PUT')
                            <input type="hidden" name="name" value="{{ $user->name }}">
                            <input type="hidden" name="email" value="{{ $user->email }}">
                            <select name="role_id" onchange="this.form.submit()" class="rounded-lg border border-gray-300 px-2 py-1 text-xs">
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ $role->label }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="py-3 pr-4 text-right">
                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline text-xs font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</div>
@endsection
