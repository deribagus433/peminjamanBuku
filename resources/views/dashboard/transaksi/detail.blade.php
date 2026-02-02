@extends('dashboard.layouts.main')

@section('title')
	Dashboard Admin | Detail Transaksi
@endsection

@section('container')
	<div class="title-container">
		<div>
			<h1 class="title">Detail Transaksi Peminjaman Buku</h1>
			<ul class="breadcrumbs">
				<li><a href="{{ route('dashboard') }}">Beranda/</a></li>
				<i class='bx bx-chevron-right divider'></i>
				<li><a href="{{ route('transaksi.index') }}">Transaksi/</a></li>
				<i class='bx bx-chevron-right divider'></i>
				<li><a href="" class="active">Detail/</a></li>
			</ul>
		</div>
	</div>


    <div class="space-y-4 text-[15px] min-w-[300px] w-full rounded-xl mt-5 bg-gray-50 p-4 shadow-sm">
        
        {{-- Sampul --}}
        <span class="font-medium text-gray-600">Buku Yang Dipinjam</span>
        <div class="flex flex-wrap mt-2 gap-3">
            <a href="{{ route('buku.show', $transaksi->buku->id_buku) }}" class="group bg-gray-200 hover:bg-gray-300 transition cursor-pointer flex items-center rounded-lg shadow justify-center p-3 flex-col gap-3">
                <img src="{{ asset('storage/image/sampul/' . $transaksi->buku->sampul) }}" class="w-[100px] h-[125px] object-cover rounded" alt="" >
                <span class="text-xs font-semibold group-hover:text-blue-600 group-hover:underline transition">{{ mb_strimwidth($transaksi->buku->judul_buku, 0, 17, '...') }}</span>
            </a>
        </div>

        {{-- Profil --}}
        <span class="font-medium text-gray-600">Pengguna Yang Meminjam</span>
        <div class="flex flex-wrap mt-2 gap-3">
            <a href="" class="group flex gap-1.5 items-center bg-gray-200 hover:bg-gray-300 transition rounded-full px-2.5 py-1 cursor-pointer">
                <img src="{{ $transaksi->user->profil ? asset('storage/image/profil/' . $transaksi->user->profil) : 'https://ui-avatars.com/api/?name='. preg_replace('/\s+/', '', $transaksi->user->nama) . '&background=random&length=2'}}" alt="" class="size-12 rounded-full object-cover">
                <span class="text-xs font-semibold group-hover:text-blue-600 group-hover:underline transition">{{ mb_strimwidth($transaksi->user->nama, 0, 8, '...') }}</span>
            </a>
        </div>

        {{-- tanggal Pinjam --}}
        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-600">Tanggal Pinjam</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-gray-800">{{$transaksi->tanggal_pinjam}}</span>
        </div>

        {{-- Tanggal Kembali --}}
        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-600">Tanggal Kembali</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-gray-800">{{$transaksi->tanggal_kembali}}</span>
        </div>

        {{-- Total Pinjam --}}
        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-600">Total Pinjam</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-gray-800">{{$transaksi->total_pinjam}}</span>
        </div>

        {{-- Dibuatnya Transaksi --}}
        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-600">Tgl Dibuat</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-gray-800">{{$transaksi->created_at}}</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-600">Status</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold "> {{$transaksi->status_label}}</span>
        </div>
        
        <div class="flex justify-end gap-3">

            {{-- Edit --}}
            @if($transaksi->status == 0)
            <a href="{{ route('transaksi.edit', $transaksi->id_transaksi) }}" class="rounded-lg bg-blue-500 px-5 py-2 text-sm font-medium text-white hover:bg-blue-600 flex items-center gap-2">
                <i class='bx bxs-pencil' ></i> Edit
            </a>
            @endif

            {{-- hapus --}}
            <form action="{{route('transaksi.destroy', $transaksi->id_transaksi)}}" method="POST">
                @method('DELETE')
                @csrf
                <button type="submit" id="btn-delete" data-pesan="Apakah Anda Yakin Ingin Menghapus Data Transaksi ini" class="rounded-lg bg-red-500 px-5 py-2 text-sm font-medium text-white hover:bg-red-600 flex items-center gap-2">
                    <i class='bx bx-trash' ></i> Hapus
                </button>
            </form>
            
            @if ($transaksi->status == 0)

                {{-- Setuju --}}
                <form action="{{route('edit_status_transaksi',[$transaksi->id_transaksi,'disetujui'])}}" method="POST">
                    @method('PUT')
                    @csrf
                    <button type="submit" id="btn-delete" data-pesan="Apakah Anda Yakin Ingin Menyetujui Data Transaksi ini" class="hidden md:flex items-center justify-center px-2 py-2 gap-2 rounded-md text-white bg-sky-500 transition-all duration-300 hover:bg-sky-600">
                        <i class='bx bx-check' ></i> Setuju
                    </button>
                </form>

                {{-- Tolak --}}
                <form action="{{route('edit_status_transaksi',[$transaksi->id_transaksi,'ditolak'])}}" method="POST">
                    @method('PUT')
                    @csrf
                    <button type="submit" id="btn-delete" data-pesan="Apakah Anda Yakin Ingin Menyetujui Data Transaksi ini" class="hidden md:flex items-center justify-center px-2 py-2 gap-2 rounded-md text-white bg-red-500 transition-all duration-300 hover:bg-red-600">
                        <i class='bx bx-x' ></i> Tolak
                    </button>
                </form>

            @elseif($transaksi->status == 1)

                {{-- Sudah Dikembalikan --}}
                <form action="{{route('edit_status_transaksi',[$transaksi->id_transaksi,'dikembalikan'])}}" method="POST">
                    @method('PUT')
                    @csrf
                    <button type="submit" id="btn-delete" data-pesan="Apakah Anda Yakin Ingin Menyetujui Data Transaksi ini" class="hidden md:flex items-center justify-center px-2 py-2 gap-2 rounded-md bg-sky-200 border border-sky-600 text-sky-800 transition-all duration-300 hover:bg-sky-600 hover:text-white "><i class='bx bx-check'></i>Dikembalikan</a>
                    </button>
                </form>
            @elseif($transaksi->status == 3)
                <form action="{{route('edit_status_transaksi',[$transaksi->id_transaksi,'dipulihkan'])}}" method="POST">
                    @method('PUT')
                    @csrf
                    <button type="submit" id="btn-delete" data-pesan="Apakah Anda Yakin Ingin Menyetujui Data Transaksi ini" class="hidden md:flex items-center justify-center px-2 py-2 gap-2 rounded-md bg-green-200 border border-green-600 text-green-800 transition-all duration-300 hover:bg-green-600 hover:text-white"><i class='bx bx-revision'></i>Pulihkan</a>
                    </button>
                </form>

                {{-- <form action="" class="hidden md:flex" method="POST">
                    @method('DELETE')
                    @csrf
                    <button type="submit" id="btn-delete" data-pesan="Apakah Anda Yakin Ingin Menghapus Data Buku" class="items-center justify-center px-2 py-1 gap-2 rounded-md bg-red-200 border border-red-600 text-red-800 transition-all duration-300 hover:bg-red-600 hover:text-white" ><i class='bx bx-trash text-xl' ></i></button>
                </form> --}}
            @endif

        </div>
    </div>


@endsection