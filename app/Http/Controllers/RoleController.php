<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Role::all();
        return view('dashboard.role.index', [
            'roles' => $data
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.role.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'role' => 'required|min:3|unique:role,role',
        ]);

        try {
            $createData = Role::create($validatedData);
            return redirect()->route('role.index')->with('success', 'role berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data role.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $role =  Role::findOrFail($id);
        // dd($role);
        return view('dashboard.role.detail',[
            'role' => $role
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $role = Role::findOrFail($id);
        return view('dashboard.role.edit',[
            'role' => $role
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'role' => 'required|min:3|unique:role,role,'.$id .',id_role'
        ]);

        try {
            $editData = Role::findOrFail($id);
            $editData->update($validatedData);
            return redirect()->route('role.index')->with('success', 'role berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data role.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
                $deleteData = Role::findOrFail($id);
                $deleteData->delete();

            return redirect()->route('role.index')->with('success', 'role berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus data role.');
        }
    }
}
