<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Kategori::query();

        if($request->filled('search')){
            $query->where('nama_kategori','like','%'. $request->search . '%');
        }

        match($request->order) {
            'asc' => $query->orderBy('nama_kategori','asc'),
            'desc' => $query->orderBy('nama_kategori','asc'),
            'newest' => $query->orderBy('created_at','desc'), 
            'oldest' => $query->orderBy('created_at','asc'), 
            default => $query->orderBy('nama_kategori','asc'),
        };


        $data = $query->get();

        return view('dashboard.kategori.index',[
            'categories' => $data
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.kategori.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());


        $validatedData = $request->validate([
            'nama_kategori' => 'required|min:3|unique:kategori,nama_kategori',
        ]);

        try {
            $createData = Kategori::create($validatedData);
            return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data kategori.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kategori = Kategori::findOrfail($id);

        return view('dashboard.kategori.detail',[
            'kategori' => $kategori
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kategori = Kategori::findOrfail($id);
        return view('dashboard.kategori.edit',[
            'kategori' => $kategori
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'nama_kategori' => 'required|min:3|unique:kategori,nama_kategori,'.$id .',id_kategori'
        ]);

        try {
            $editData = Kategori::findOrFail($id);
            $editData->update($validatedData);
            return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data kategori.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
                $deleteData = Kategori::findOrFail($id);
                $deleteData->delete();

            return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus data kategori.');
        }
    }
}
