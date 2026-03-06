<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('CSS/nav.css') }}">
    <title>User</title>
</head>

<body>
    @extends('layouts.stock_layout')

    @section('title', 'User')

    @section('content')
        @if (Auth::user()->role == 'admin')
            @if ($mode == 'create')

                <h2 class="text-2xl font-bold mb-6">Create Employee</h2>
                <form method="POST" action="{{ route('user.store') }}" class="bg-white border rounded-xl p-8 space-y-6">

                    @csrf

                    <div class="grid md:grid-cols-2 gap-6">

                        <div>
                            <label class="block text-sm font-semibold mb-2">User Name</label>
                            <input type="text" name="name" required class="w-full border rounded-lg px-4 py-3">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Role</label>
                            <select name="role" required class="w-full border rounded-lg px-4 py-3">
                                <option value="">Select Role</option>
                                <option value="salesman">Salesman</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold mb-2">Email</label>
                            <input type="email" name="email" required class="w-full border rounded-lg px-4 py-3">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Phone</label>
                            <input type="text" name="phone" class="w-full border rounded-lg px-4 py-3">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Password</label>
                            <input type="password" name="password" required class="w-full border rounded-lg px-4 py-3">
                        </div>

                    </div>

                    <div class="flex justify-end gap-3 pt-6 border-t">
                        <a href="{{ route('user_acc') }}" class="px-6 py-2 bg-gray-200 rounded-lg">
                            Cancel
                        </a>

                        <button type="submit" class="px-6 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                            Create Account
                        </button>

                    </div>

                </form>
            @elseif($mode == 'edit')
                <h2 class="text-2xl font-bold mb-6">Edit Employee</h2>

                <form method="POST" action="{{ route('user.update', $editUser->id) }}" class="bg-white border rounded-xl p-8 space-y-6">

                    @csrf

                    <div class="grid md:grid-cols-2 gap-6">

                        <div>
                            <label>User Name</label>
                            <input type="text" name="name" value="{{ $editUser->name }}"
                                class="w-full border rounded-lg px-4 py-3">
                        </div>

                        <div>
                            <label>Role</label>
                            <select name="role" class="w-full border rounded-lg px-4 py-3">

                                <option value="admin" {{ $editUser->role == 'admin' ? 'selected' : '' }}>
                                    Admin
                                </option>

                                <option value="salesman" {{ $editUser->role == 'salesman' ? 'selected' : '' }}>
                                    Salesman
                                </option>

                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ $editUser->email }}"
                                class="w-full border rounded-lg px-4 py-3">
                        </div>

                        <div>
                            <label>Phone</label>
                            <input type="text" name="phone" value="{{ $editUser->phone }}"
                                class="w-full border rounded-lg px-4 py-3">
                        </div>

                    </div>

                    <div class="flex justify-end gap-3 mt-6">

                        <a href="{{ route('user_acc') }}" class="px-6 py-2 bg-gray-200 rounded-lg">
                            Cancel
                        </a>

                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg">
                            Update
                        </button>

                    </div>

                </form>
            @else
                <div class="space-y-6">

                    <!-- USER CARD -->
                    <section class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

                        <div class="p-6 border-b border-slate-200 flex justify-between items-center">

                            <div class="flex items-center gap-3">
                                <span class="material-icons text-primary">person</span>
                                <h2 class="text-lg font-bold">{{ Auth::user()->name }}</h2>
                            </div>

                        </div>

                        <div class="p-6">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-slate-600">ROLE</label>
                                    <div class="text-slate-800 font-bold">{{ Auth::user()->role }}</div>
                                </div>

                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-slate-600">EMAIL</label>
                                    <div class="text-slate-800 font-bold">{{ Auth::user()->email }}</div>
                                </div>

                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-slate-600">Phone Number</label>
                                    <div class="text-slate-800 font-bold">{{ Auth::user()->phone ?? '-' }}</div>
                                </div>

                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-slate-600">JOIN DATE</label>
                                    <div class="text-slate-800 font-bold">
                                        {{ Auth::user()->created_at->format('M j, Y') }}</div>
                                </div>

                            </div>

                        </div>

                    </section>


                    <!-- TABLE CARD -->
                    <section class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

                        <div class="p-6 border-b border-slate-200 flex justify-between items-center">

                            <div class="flex items-center gap-3">
                                <span class="material-icons text-primary">group</span>
                                <h2 class="text-lg font-bold">All Employee Information</h2>
                            </div>

                            <form method="GET" action="{{ route('user_acc') }}" class="flex items-center gap-6">

                                <div class="flex-1">
                                    <input type="text" name="search" value="{{ request('search') }}"
                                        placeholder="Search name Employee" class="w-full px-4 py-3 rounded-xl border">
                                </div>

                                <select name="role" onchange="this.form.submit()" class="px-4 py-3 rounded-xl border">

                                    <option value="">All Roles</option>

                                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>
                                        Admin
                                    </option>

                                    <option value="salesman" {{ request('role') == 'salesman' ? 'selected' : '' }}>
                                        Salesman
                                    </option>

                                </select>

                            </form>

                            <a href="{{ route('user.create') }}"
                                class="bg-blue-600 text-white px-6 py-3 rounded-xl shadow hover:bg-blue-700 transition">
                                + Add New Employee
                            </a>

                        </div>


                        <div class="overflow-x-auto">

                            <table class="min-w-full text-sm">

                                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">

                                    <tr>
                                        <th class="px-6 py-4 text-left">Employee Name</th>
                                        <th class="px-6 py-4 text-left">Employee ID</th>
                                        <th class="px-6 py-4 text-left">Phone Number</th>
                                        <th class="px-6 py-4 text-left">Email</th>
                                        <th class="px-6 py-4 text-left">Role</th>
                                        <th class="px-6 py-4 text-left">Action</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach ($users as $user)
                                        <tr class="border-b hover:bg-gray-50">

                                            <td class="px-6 py-4">{{ $user->name }}</td>
                                            <td class="px-6 py-4">{{ $user->id }}</td>
                                            <td class="px-6 py-4">{{ $user->phone ?? '-' }}</td>
                                            <td class="px-6 py-4">{{ $user->email }}</td>
                                            <td class="px-6 py-4">{{ $user->role }}</td>

                                            <td class="px-6 py-4">
                                                <a href="{{ route('user.edit', $user->id) }}"
                                                    class="text-red-600 font-semibold">
                                                    Edit
                                                </a>
                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    </section>

                </div>

            @endif
        @else
            <div class="space-y-6">

                <!-- USER CARD -->
                <section class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

                    <div class="p-6 border-b border-slate-200 flex justify-between items-center">

                        <div class="flex items-center gap-3">
                            <span class="material-icons text-primary">person</span>
                            <h2 class="text-lg font-bold">{{ Auth::user()->name }}</h2>
                        </div>

                    </div>

                    <div class="p-6">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-slate-600">ROLE</label>
                                <div class="text-slate-800 font-bold">{{ Auth::user()->role }}</div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-slate-600">EMAIL</label>
                                <div class="text-slate-800 font-bold">{{ Auth::user()->email }}</div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-slate-600">Phone Number</label>
                                <div class="text-slate-800 font-bold">{{ Auth::user()->phone ?? '-' }}</div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-slate-600">JOIN DATE</label>
                                <div class="text-slate-800 font-bold">{{ Auth::user()->created_at->format('M j, Y') }}
                                </div>
                            </div>

                        </div>

                    </div>

                </section>

        @endif

    @endsection
</body>

</html>
