<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function user_acc(Request $request)
    {

        $query = User::query();

        // ค้นหาชื่อ
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // กรอง role
        if ($request->role) {
            $query->where('role', $request->role);
        }

        $roles = User::all();
        $users = $query->get();

        $mode = 'view';

        return view('user_acc', compact('users', 'roles', 'mode'));
    }




    public function create()
    {
        $users = User::paginate(10);

        $mode = 'create';

        return view('user_acc', compact('users', 'mode'));
    }

    // EDIT PAGE
    public function edit($id)
    {
        $users = User::paginate(10);

        $editUser = User::findOrFail($id);

        $mode = 'edit';

        return view('user_acc', compact('users', 'mode', 'editUser'));
    }


    public function store(Request $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('user_acc')->with('success', 'User created successfully');
    }


    public function update(Request $request, $id)
    {

        $user = User::findOrFail($id);

        $user->update([
            'name' => $request->name,
            'role' => $request->role,
            'email' => $request->email,
            'phone' => $request->phone
        ]);

        return redirect()->route('user_acc')->with('success', 'User updated');
    }
}
