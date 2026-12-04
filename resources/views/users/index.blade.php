@extends('layouts.app')

@section('header-title', 'DATA USER')
@section('header-description', 'Kelola pengguna SIPRA.')

@section('header-actions')
    <div class="users-header">
        <a href="{{ route('users.create') }}" class="btn-tambah-user">
            <i class="bi bi-person-plus-fill"></i>
            Tambah User
        </a>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/users.css') }}">
@endpush

@section('content')
<div class="users-page">

    {{-- Notifikasi berhasil --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi gagal --}}
    @if(session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- Validasi --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Kartu tabel user --}}
    <div class="card">
        <div class="card-body">

            {{-- Pencarian --}}
            <form
                action="{{ route('users.index') }}"
                method="GET"
                class="users-search"
            >
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama atau email user..."
                    value="{{ request('search') }}"
                >

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-search"></i>
                    Cari
                </button>

                <a href="{{ route('users.index') }}"
                   class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset
                </a>
            </form>

            {{-- Tabel data user --}}
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama User</th>
                            <th>Email</th>
                            <th>Tanggal Terdaftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    {{ $users->firstItem() + $loop->index }}
                                </td>

                                <td>{{ $user->name }}</td>

                                <td>{{ $user->email }}</td>

                                <td>
                                    {{ $user->created_at
                                        ? $user->created_at->format('d-m-Y')
                                        : '-' }}
                                </td>

                               <td>
    <a
        href="{{ route('users.edit', $user->id) }}"
        class="btn btn-sm btn-warning"
        title="Edit user"
    >
        <i class="bi bi-pencil-square"></i>
        Edit
    </a>

    @if(auth()->id() !== $user->id)
        <button
            type="button"
            class="btn btn-sm btn-danger"
            onclick="bukaPopupHapus(
                '{{ route('users.destroy', $user->id) }}',
                '{{ addslashes($user->name) }}'
            )"
        >
            <i class="bi bi-trash"></i>
            Hapus
        </button>
    @endif
</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    <i class="bi bi-people"
                                       style="font-size: 28px;"></i>

                                    <p>
                                        @if(request('search'))
                                            User dengan kata kunci
                                            "{{ request('search') }}"
                                            tidak ditemukan.
                                        @else
                                            Belum ada data user.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($users->hasPages())
                <div class="mt-3">
                    {{ $users->links() }}
                </div>
            @endif

        </div>
    </div>

</div>
{{-- POPUP KONFIRMASI HAPUS USER --}}
<div class="popup-overlay" id="popupHapusUser">
    <div class="popup-hapus">

        <div class="popup-icon">
            <i class="bi bi-trash3-fill"></i>
        </div>

        <h3>Hapus Pengguna?</h3>

        <p>
            Apakah kamu yakin ingin menghapus pengguna
            <strong id="namaUserHapus"></strong>?
            <br>
            Data yang sudah dihapus tidak dapat dikembalikan.
        </p>

        <div class="popup-actions">
            <button
                type="button"
                class="popup-btn popup-batal"
                onclick="tutupPopupHapus()"
            >
                Batal
            </button>

            <form id="formHapusUser" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit" class="popup-btn popup-konfirmasi">
                    <i class="bi bi-trash3"></i>
                    Ya, Hapus
                </button>
            </form>
        </div>

    </div>
</div>

<script>
    function bukaPopupHapus(url, nama) {
        document.getElementById('formHapusUser').action = url;
        document.getElementById('namaUserHapus').textContent = nama;

        document.getElementById('popupHapusUser')
            .classList.add('active');
    }

    function tutupPopupHapus() {
        document.getElementById('popupHapusUser')
            .classList.remove('active');
    }

    document.getElementById('popupHapusUser')
        .addEventListener('click', function(e) {
            if (e.target === this) {
                tutupPopupHapus();
            }
        });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            tutupPopupHapus();
        }
    });
</script>
@endsection