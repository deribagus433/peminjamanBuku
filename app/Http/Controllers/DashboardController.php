<?php

namespace App\Http\Controllers;

use Log;
use Exception;
use Carbon\Carbon;
use App\Models\Buku;
use App\Models\Buku_Favorit;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;

class DashboardController extends Controller
{
    public function index() {

        $jam = Carbon::now()->hour;
        $tahun = Carbon::now()->year;

        $dataMentah = DB::table('transaksi')
                        ->selectRaw('MONTH(created_at) as bulan,status,tanggal_kembali,COUNT(*) as total')
                        ->whereYear('created_at', $tahun)
                        ->groupBy('bulan', 'status','tanggal_kembali')
                        ->get();

        $bulanTransaksi = [
                'Ditunda' => array_fill(0,12,0),
                'Dipinjam' => array_fill(0,12,0),
                'Telat' => array_fill(0,12,0),
                'Kembali' => array_fill(0,12,0),
                'Ditolak' => array_fill(0,12,0),
        ];

        $hariIni = Carbon::today();
        foreach ($dataMentah as $data) {
            $index = $data->bulan - 1;
            // jika statusnya 1 dan tanggal kembali lewat daei hari ini maka dia dianggap data telat
            if($data->status == 1 && Carbon::parse($data->tanggal_kembali)->lt($hariIni)) {
                $bulanTransaksi['Telat'][$index]+= $data->total;
                continue;
            }

            match($data->status) {
                0 => $bulanTransaksi['Ditunda'][$index] += $data->total,
                1 => $bulanTransaksi['Dipinjam'][$index] += $data->total,
                2 => $bulanTransaksi['Kembali'][$index] += $data->total,
                3 => $bulanTransaksi['Ditolak'][$index] += $data->total,
                default => null,

            };
        }
        

        $salam = '';
        if ($jam >= 5 && $jam < 11) {
            $salam = 'Pagi';
        } elseif ($jam >= 11 && $jam < 15) {
            $salam = 'Siang';
        } elseif ($jam >= 15 && $jam < 18) {
            $salam = 'Sore';
        } else {
            $salam = 'Malam';
        }

        $transaksiKu = Transaksi::where('user_id',auth()->user()->id_user)
                                ->where('status',1)
                                ->get();

        $bukuPopuler = Buku::withCount([
        'transaksi as total_pinjam' =>function($query) {
            $query->where('status', 1);
        }
        ])->orderByDesc('total_pinjam')->limit(4)->get();

        $kategoriPopuler = Kategori::withCount('buku')
                            ->orderByDesc('buku_count')->limit(5)->get();

        $totalBuku = Buku::count();
        $totalTransaksi = Transaksi::count();
        $totalUser = User::count();
        $totalKategori = Kategori::count();
        

        return view('dashboard.index', [
            'totalBuku' => $totalBuku,
            'totalTransaksi' => $totalTransaksi,
            'totalUser' => $totalUser,
            'totalKategori' => $totalKategori,
            'salam' => $salam,
            'bulanTransaksi' =>$bulanTransaksi,
            'transaksiKu' => $transaksiKu,
            'bukuPopuler' => $bukuPopuler,
            'kategoriPopuler' => $kategoriPopuler
        ]);

        return view('dashboard.index');
    }

    public function edit_profil() {

    $user = User::findOrFail(auth()->user()->id_user);
        return view('dashboard.edit_profil',[
            'user' => $user
        ]);
    }

    public function edit_profil_post(Request $request) {
        $id = auth()->user()->id_user;
        $validate = $request->validate([
        'nama' => 'required|min:2',
        'username' => 'required|min:3|unique:user,username,' . $id . ',id_user',
        
    ]);

    try {
        $user = User::findOrFail($id);
        $user->update($validate);

        return redirect()
            ->route('edit_profil')
            ->with('success', 'berhasil mengedit profil');
    } catch (\Exception $e) {
        \Log::error($e->getMessage());
        return redirect()
            ->back()
            ->with('error', 'Terjadi kesalahan saat menyimpan data user.');
    }

    }

    public function edit_password(Request $request) {
        $request->session()->flash('password_edit', true);

        $validate = $request->validate([
            'password_lama' => 'required', 
            'password' => 'required|min:5|confirmed', 
        ]);

        try {
            $id = auth()->user()->id_user;
            $user = User::findOrFail($id);
            if(!Hash::check($validate['password_lama'],$user->password)) {
            return redirect()->route('edit_profil')
                            ->withErrors(['password_lama'=>'password lama tidak sesuai'])
                            ->withInput();
        }

        $password = Hash::make($validate['password']);
        $user->update(['password'=> $password]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('sukses', 'berhasil mengedit profil');
    } catch (\Exception $e) {
        \Log::error($e->getMessage());
        return redirect()
            ->back()
            ->with('error', 'Terjadi kesalahan saat menyimpan data user.');
    }
    }

    public function pinjam(Request $request) {

        $buku = Buku::where('id_buku', $request->buku_id)->firstOrFail();
        
        $validate = $request->validate([
            'tanggal_pinjam' =>'required|date|after_or_equal:today',
            'tanggal_kembali' =>'required|date|after:tanggal_pinjam',
            'total_pinjam' =>'required|integer|min:1',
        ]);


        // total pinjam tidak boleh lebih dari jumlah stok sekarang
        if($request->total_pinjam > $buku->stok) {
            return back()->withErrors([
                'total_pinjam' => 'total pinjam melebihi stok saat ini'
            ])->withInput();
        };

        $tanggalPinjam = Carbon::parse($request->tanggal_pinjam);
        $tanggalKembali = Carbon::parse($request->tanggal_kembali);

        if($tanggalKembali->gt($tanggalPinjam->copy()->addYear())) {
            return back()->withErrors([
                'tanggal_kembali' => "tanggal kembali maksimal 1 tahun dari tanggal pinjam"
            ])->withInput();
        }

        // if($tanggalkembali->diffIndays($tanggalpinjam) < 1) {
        //     return back()->withErrors([
        //         'tanggal_kembali' => "tanggal kembali minimal 1 hari dari tanggal pinjam"
        //     ])->withInput();
        // }

        try{
            $validate['user_id'] = auth()->user()->id_user;
            $validate['buku_id'] = $buku->id_buku;
            $validate['status'] = 0;

            Transaksi::create($validate);
             return redirect()->back()->with('success', 'transaksi berhasil ditambahkan!');
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan saat menyimpan data transaksi.');
        }
    }

    public function riwayat(Request $request) {

        $query = Transaksi::with('buku');

        if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {

            $q->where('id_transaksi', 'like', "%{$search}%")

              ->orWhereHas('buku', function ($b) use ($search) {
                    $b->where('judul_buku', 'like', "%{$search}%")
                      ->orWhere('kode_buku', 'like', "%{$search}%");
              })

              ->orWhereHas('user', function ($u) use ($search) {
                    $u->where('nama', 'like', "%{$search}%")
                      ->orWhere('username', 'like', "%{$search}%");
              });
        });
    }
    
        $transaksiPerBulan = $query->where('user_id', auth()->user()->id_user)
                                                    ->whereIn('status',[1,2])
                                                    ->orderByDesc('created_at')
                                                    ->get()
                                                    ->groupBy(function($item){
                                                        return $item->created_at->format('Y-m');
                                                    })
                                                    ->map(function($items, $bulan) {
                                                        return[
                                                            'label' => Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y'),
                                                            'items' => $items
                                                        ];
                                                    });

        return view('dashboard.riwayat', [
            'transaksiPerBulan' =>$transaksiPerBulan
        ]);
    }

    public function favorit(Request $request) {
        $bukuFavorit = Buku_Favorit::where('user_id', auth()->user()->id_user);

        if($request->filled('search')) {
            $bukuFavorit->whereHas('buku', function ($q) use ($request){
                $q->where('judul_buku', 'like', "%$request->search%");
            });
        }

        $bukuFavorit = $bukuFavorit->get();

        return view('dashboard.favorit',[
            'bukufavorit' => $bukuFavorit
        ]);
    }

    public function favorit_toggle(Request $request, string $id) {
        $userId = auth()->user()->id_user;

        $favorit = Buku_Favorit::where('user_id', $userId)
                                ->where('buku_id', $id)
                                ->first();
        
        if($favorit) {
            $favorit->delete();
        }else{
            Buku_Favorit::create([
                'user_id' => $userId,
                'buku_id' => $id
            ]);
        }

        return redirect()->back();
    }

    public function favorit_delete( string $id) {
        
        try{
            $favorit = Buku_Favorit::findOrFail($id);
            
            $favorit->delete();
                
            return redirect()->route('dashboard.favorit')->with('success', 'Pengguna berhasil dihapus!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus data user.');
        }
    }
}
