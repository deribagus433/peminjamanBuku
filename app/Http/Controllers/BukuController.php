<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Helper\ImageHelper;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    protected $imageHelper;
    protected $sampulPath = '/image/sampul/';
    public function __construct(ImageHelper $imageHelper) {
        $this->imageHelper = $imageHelper;

    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Buku::query();

        if($request->filled('search')){
            $query->where('judul_buku','like','%'. $request->search . '%')
                ->orWhere('kode_buku', 'like', '%' . $request->search . '%');            
        }

        match($request->order) {
            'asc' => $query->orderBy('judul_buku','asc'),
            'desc' => $query->orderBy('judul_buku','asc'),
            'newest' => $query->orderBy('created_at','desc'),
            'oldest' => $query->orderBy('created_at','asc'),
            default => $query->orderBy('judul_buku','asc'),
        };

        $data = $query->get();

        return view('dashboard.buku.index',[
            'books' => $data
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('dashboard.buku.create', [
            'kategoris' => Kategori::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
                'kode_buku' => 'required|string|min:3|unique:buku,kode_buku',
                'judul_buku' => 'required|string|min:3|unique:buku,judul_buku',
                'penulis' => 'required|string|min:3',
                'penerbit' => 'required|string|min:3',
                'tanggal_terbit' => 'required|date',
                'kategori_id' => 'required|exists:kategori,id_kategori',
                'stok' => 'required|integer|min:0',
                'deskripsi' => 'required|string|min:3'

        ]);

        

        try {

        $file = $request->file('sampul');
        if ($request->hasFile('sampul')) {
            $file = $request->file('sampul');
            $file = $this->imageHelper->uploadImage($file, $this->sampulPath);
        }

        $validatedData['sampul'] = $file;


            $createData = Buku::create($validatedData);
            return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data buku.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $buku = Buku::findOrfail($id);

        return view('dashboard.buku.detail',[
            'buku' => $buku
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);
        return view('dashboard.buku.edit',[
            'buku' => $buku,
            'kategoris' => Kategori::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
                'judul_buku' => 'required|string|min:3',
                'kode_buku' => "required|string|min:3|unique:buku,kode_buku,$id,id_buku",
                'penulis' => 'required|string|min:3',
                'penerbit' => 'required|string|min:3',
                'tanggal_terbit' => 'required|date',
                'kategori_id' => 'required|exists:kategori,id_kategori',
                'stok' => 'required|integer|min:0',
                'sampul' => 'sometimes|required|image|mimes:jpg,png,jpeg|max:3072',
                'deskripsi' => 'required|string|min:10',
        ]);

        try {
            $buku = Buku::findOrFail($id);
            $sampul = $buku->sampul;

        // upload foto baru
        if ($request->hasFile('sampul')) {
            if ($sampul) {
                $sampul = $this->imageHelper->uploadImage(
                    $request->file('sampul'),
                    $this->sampulPath,
                    $sampul
                );
            } else {
                $sampul = $this->imageHelper->uploadImage(
                    $request->file('sampul'),
                    $this->sampulPath
                );
            }
        }

        $validatedData['sampul'] = $sampul;

            $buku->update($validatedData);
            return redirect()->route('buku.index')->with('success', 'Buku berhasil di edit!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data Buku.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
                $sampul = Buku::findOrFail($id);

                if($sampul->sampul != null) {
                    $imageLama = $this->sampulPath . $sampul->sampul;
                    $this->imageHelper->deleteImage($imageLama);
                }
                $sampul->delete();

                $sampul->delete();

            return redirect()->route('buku.index')->with('success', 'Buku berhasil di hapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus data Buku.');
        }
    }
}
