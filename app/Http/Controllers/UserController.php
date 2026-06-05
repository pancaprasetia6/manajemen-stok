<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $employees = User::where('role', 'employee')->get();
        return view('owner.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('owner.employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'employee'
        ]);

        return redirect()->route('owner.employees.index')
            ->with('success', 'Karyawan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $employee = User::findOrFail($id);
        return view('owner.employees.edit', compact('employee'));
    }

    public function update(Request $request, $id)
    {
        $employee = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
        ];
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        $employee->update($data);

        return redirect()->route('owner.employees.index')
            ->with('success', 'Karyawan berhasil diupdate');
    }

    public function destroy($id)
    {
        $employee = User::findOrFail($id);
        
        // Cegah menghapus diri sendiri
        if ($employee->id === auth()->id()) {
            return redirect()->route('owner.employees.index')
                ->with('error', 'Tidak dapat menghapus akun sendiri');
        }
        
        $employee->delete();
        
        return redirect()->route('owner.employees.index')
            ->with('success', 'Karyawan berhasil dihapus');
    }
    
    public function show($id)
    {
        $employee = User::findOrFail($id);
        return view('owner.employees.show', compact('employee'));
    }
} 