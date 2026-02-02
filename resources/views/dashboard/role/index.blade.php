@extends('dashboard.layouts.main')

@section('title')
Dashboard Admin|Hak Akses Data
@endsection
@section('container')
    
            <div class="title-container">
                <div>
                    <h1 class="title">Halaman Hak Akses</h1>
                    <ul class="breadcrumbs">
                        <li><a href="#">Beranda</a></li>
                        <li class="divider">/</li>
                        <li><a href="#" class="active">Hak Akses</a></li>
                    </ul>
                </div>

                <a href="{{route('role.create')}}" class="btn-plus"> <i class='bx bx-plus' ></i>Tambah Data</a>
            </div>
			{{-- alert --}}
            @if(session()->has('success'))
                <div class="flex mt-3 items-center gap-3 rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-700">
                    <i class='bx bx-check-circle text-lg'></i>
                    <span>{{session('success')}}</span>
                </div>
            @endif
            @if(session()->has('error'))
                <div class="flex mt-3 items-center gap-3 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <i class='bx bx-x-circle text-lg'></i>
                    <span>{{session('error')}}</span>
                </div>
            @endif

            <div class="overflow-x-auto rounded-xl border mt-3 border-gray-200 shadow-sm">
            <table class="min-w-full border-collapse text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">No</th>
                        <th class="px-4 py-3 text-left font-semibold">Hak Akses</th>
                        <th class="px-4 py-3 text-left font-semibold hidden min-[600px]:table-cell">Total Pengguna</th>
                        <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($roles as $role)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 font-medium">{{ $role->role }}</td>
                            <td class="px-4 py-3 font-medium hidden min-[600px]:table-cell">{{ $role->user->count() }}</td>
                            <td class="px-4 py-3 flex justify-center items-center gap-2">
                                <a href="{{ route('role.show', $role->id_role) }}"
                                    class="inline-flex items-center gap-1 rounded-lg bg-blue-500 px-3 py-1 text-xs text-white hover:bg-blue-600">
                                    <i class='bx bxs-info-circle'></i> Info
                                </a>
                                <a href="{{ route('role.edit', $role->id_role) }}" class="hidden min-[900px]:inline-flex items-center gap-1 rounded-lg bg-blue-500 px-3 py-1 text-xs text-white hover:bg-blue-600">
                                    <i class='bx bxs-pencil'></i> Edit
                                </a>

                                <form action="{{ route('role.destroy', $role->id_role) }}" class="hidden min-[900px]:block" method="POST">
                                    @method('DELETE')
                                    @csrf
                                    <button data-pesan="Apakah Anda Yakin Ingin Menghapus Data Ini ?" id="btn-delete" type="submit" class="inline-flex items-center gap-1 rounded-lg bg-red-500 px-3 py-1 text-xs text-white hover:bg-red-600">
                                    <i class='bx bxs-trash'></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="100%" class="py-3 font-semibold text-center">
                                Data Role Kosong
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
@endsection