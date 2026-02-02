@extends('dashboard.layouts.main')

@section('title')
	Dashboard Admin | Edit Transaksi
@endsection

@section('container')
	<div class="title-container">
		<div>
			<h1 class="title">Edit Transaksi Peminjaman Buku</h1>
			<ul class="breadcrumbs">
				<li><a href="{{ route('dashboard') }}">Beranda</a></li>
				<i class='bx bx-chevron-right divider'></i>
				<li><a href="{{ route('transaksi.index') }}">Transaksi</a></li>
				<i class='bx bx-chevron-right divider'></i>
				<li><a href="" class="active">Edit</a></li>
			</ul>
		</div>
	</div>

    {{-- error alert --}}
    @if (session()->has('error'))
        <div class="flex mt-3 items-center gap-3 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
            <i class='bx bx-x-circle text-lg'></i>
            <span>
                {{ session('error') }}
            </span>
        </div>
    @endif

    <form method="POST" action="{{ route('transaksi.update', $transaksi->id_transaksi)}}" class="w-full rounded-lg bg-white shadow-md shadow-gray-200/60 p-3 sm:p-6 space-y-4">
        @method('PUT')
        @csrf

        {{-- input buku --}}
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">Pilih Buku</label>
            <select id="bukuSelect" name="buku_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500">
                @foreach ($buku as $item)
                    <option value="{{ $item->id_buku }}" data-stok="{{ $item->stok }}" {{ old('buku_id', $transaksi->buku_id) == $item->id_buku ? 'selected' : '' }}>
                        {{ $item->kode_buku }} - {{ $item->judul_buku }} - {{ $item->stok }}
                    </option>
                @endforeach
            </select>
        </div>
        @error('buku_id')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        {{-- input user --}}
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">Pilih User</label>
            <select name="user_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500">
                @foreach ($user as $item)
                    <option value="{{ $item->id_user }}"  {{ old('user_id', $transaksi->user_id) == $item->id_user ? 'selected' : '' }}>
                        {{ $item->nama }} - {{ $item->username }}
                    </option>
                @endforeach
            </select>
        </div>
        @error('user_id')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror
        
        {{-- input tanggal_pinjam --}}
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">Tanggal Pinjam</label>
            <input type="date" value="{{old('tanggal_pinjam', $transaksi->tanggal_pinjam)}}" name="tanggal_pinjam" placeholder="Masukkan Tanggal Pinjam" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500"/>
        </div>
        @error('tanggal_pinjam')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        {{-- input tanggal_kembali --}}
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">Tanggal Kembali</label>
            <input type="date" value="{{old('tanggal_kembali', $transaksi->tanggal_kembali)}}" name="tanggal_kembali" placeholder="Masukkan Tanggal Kembali..." class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500"/>
        </div>
        @error('tanggal_kembali')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Input total -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">Jumlah Buku</label>
            <input
                type="number"
                id="jumlahInput"
                name="total_pinjam"
                value="{{ old('total_pinjam', $transaksi->total_pinjam) }}"
                min="1"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500"
                placeholder="Masukkan jumlah buku"
            />

        </div>
        @error('total_pinjam')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        {{-- input status --}}
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">Status</label>
            <select name="status" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500">
                <option value="0" {{old('status') == "0" ? "selected" : ''}}>Ditunggu</option>
                <option value="1" {{old('status') == "1" ? "selected" : ''}}>Disetujui</option>
                <option value="2" {{old('status') == "2" ? "selected" : ''}}>Dikembalikan</option>
                <option value="3" {{old('status') == "3" ? "selected" : ''}}>Ditolak</option>
            </select>
        </div>
        @error('status')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Button (Left) -->
        <div class="flex justify-end">
            <button type="submit" class="rounded-sm bg-violet-500 px-5 py-2 text-sm font-medium text-white hover:bg-violet-600 flex items-center gap-2">
                <i class='bx bx-plus' ></i> Tambah
            </button>
        </div>

    </form>

    <script>
        const bukuSelect = document.getElementById('bukuSelect');
        const jumlahInput = document.getElementById('jumlahInput');

        bukuSelect.addEventListener('change', function () {
            const stok = this.options[this.selectedIndex].dataset.stok;

            if (stok) {
                jumlahInput.max = stok;

                // kalau isi sebelumnya lebih besar dari stok
                if (jumlahInput.value > stok) {
                    jumlahInput.value = stok;
                }
            } else {
                jumlahInput.removeAttribute('max');
            }
        });

        jumlahInput.addEventListener('input', function () {
            const max = parseInt(this.max);
            if (this.value > max) {
                this.value = max;
            }
        });
    </script>


@endsection