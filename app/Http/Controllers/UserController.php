<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Helper\ImageHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected $imageHelper;
    protected $profilPath = 'image/profil/';
    public function __construct(ImageHelper $imageHelper) {
        $this->imageHelper = $imageHelper;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::query();

        // seacr
        if ($request->filled('search')) {
            $query->where('nama','like','%'. $request->search . '%')
                ->orWhere('username', 'like', '%' . $request->search . '%');
        }

        match ($request->order) {
            'asc' => $query->orderBy('nama', 'asc'),
            'desc' => $query->orderBy('nama', 'desc'),
            'newest' => $query->orderBy('created_at', 'desc'),
            'oldest' => $query->orderBy('created_at', 'asc'),
            default => $query->orderBy('nama', 'asc'),
        };

        $data = $query->get();
    
        return view('dashboard.user.index',[
            'users' => $data
        ]);
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('dashboard.user.create',[
            'roles' => $roles
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validate = $request->validate([
        'nama' => 'required|min:2',
        'username' => 'required|min:3|unique:user,username',
        'password' => 'required|min:5|confirmed',
        'role_id' => 'required|exists:role,id_role',
        'profil' => 'nullable|image|mimes:jpg,png,jpeg|max:3072'
    ]);

    try {
        $file = $request->file('profil');
        if ($request->hasFile('profil')) {
            $file = $request->file('profil');
            $file = $this->imageHelper->uploadImage($file, $this->profilPath);
        }

        $validate['profil'] = $file;
        $validate['password'] = Hash::make($validate['password']);

        User::create($validate);
        return redirect()
            ->route('user.index')
            ->with('success', 'Pengguna berhasil ditambahkan!');
    } catch (\Exception $e) {
        \Log::error($e->getMessage());
        return redirect()
            ->back()
            ->with('error', 'Terjadi kesalahan saat menyimpan data user.');
    }
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrfail($id);

        return view('dashboard.user.detail',[
            'user' => $user
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        return view('dashboard.user.edit',[
            'roles' => $roles,
            'user' => $user
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $validate = $request->validate([
        'nama' => 'required|min:2',
        'username' => 'required|min:3|unique:user,username,' . $id . ',id_user',
        'role_id' => 'required|exists:role,id_role',
        'profil' => 'nullable|image|mimes:jpg,png,jpeg|max:3072',
        'inputHapus' => 'required|in:true,false'
    ]);

    try {
        $user = User::findOrFail($id);
        $profil = $user->profil;

        // hapus foto lama
        if ($validate['inputHapus'] === "true") {
            if ($profil) {
                $this->imageHelper->deleteImage(
                    $this->imagePath . $profil
                );
            }
            $profil = null;
        }

        // upload foto baru
        if ($request->hasFile('profil')) {
            if ($profil) {
                $profil = $this->imageHelper->uploadImage(
                    $request->file('profil'),
                    $this->imagePath,
                    $profil
                );
            } else {
                $profil = $this->imageHelper->uploadImage(
                    $request->file('profil'),
                    $this->imagePath
                );
            }
        }

        $validate['profil'] = $profil;

        $user->update($validate);

        return redirect()
            ->route('user.index')
            ->with('success', 'Pengguna Berhasil Diperbarui!');
    } catch (\Exception $e) {
        \Log::error($e->getMessage());
        return redirect()
            ->back()
            ->with('error', 'Terjadi kesalahan saat menyimpan data pengguna.');
    }
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
                $deleteData = User::findOrFail($id);

                if($deleteData->profil != null) {
                    $imageLama = $this->profilPath . $deleteData->profil;
                    $this->imageHelper->deleteImage($imageLama);
                }
                $deleteData->delete();

            return redirect()->route('user.index')->with('success', 'Pengguna berhasil dihapus!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus data user.');
        }
    }
}
