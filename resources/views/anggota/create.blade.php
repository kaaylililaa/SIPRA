@extends('layouts.app')

@section('title', 'Tambah Anggota - SIPRA')
@section('header-title', 'TAMBAH ANGGOTA')
@section('header-description', 'Tambahkan data anggota baru Perpustakaan Desa Rajeg Bersatu.')
@section('header-icon', 'bi bi-plus-circle-fill')

@section('header-icon', 'bi bi-plus-circle-fill')

@section('header-actions')
    <a href="{{ route('anggota.index') }}" class="create-back-link">
        <i class="bi bi-arrow-left"></i>
        Kembali
    </a>
@endsection

@section('content')

<div class="anggota-form-container">

    <div class="anggota-form-card">

        <form action="{{ route('anggota.store') }}" method="POST" enctype="multipart/form-data">
        
<div class="anggota-foto-group">
    <label for="foto">Foto Anggota</label>

    <div class="foto-upload-wrapper">
        <input
            type="file"
            name="foto"
            id="foto"
            accept="image/jpeg,image/png,image/jpg"
        >
    </div>

    <small class="foto-hint">
        Format foto: JPG, JPEG, atau PNG.
    </small>

    {{-- PREVIEW FOTO --}}
    <div id="foto-preview-container" class="foto-preview-container" style="display: none;">
        <img id="foto-preview" src="" alt="Preview Foto Anggota">

        <div class="foto-preview-info">
            <span>Preview Foto Anggota</span>
            <button type="button" id="hapus-foto" class="btn-hapus-foto">
                <i class="bi bi-trash"></i> Hapus Foto
            </button>
        </div>
    </div>

    @error('foto')
        <small class="form-error">{{ $message }}</small>
    @enderror
</div>

        @csrf

            <div class="anggota-form-grid">

                {{-- NAMA --}}
                <div class="anggota-form-group full-width">
                    <label for="nama">Nama Lengkap</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        value="{{ old('nama') }}"
                        required
                    >

                    @error('nama')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- NIK --}}
                <div class="anggota-form-group full-width">
                    <label for="nik">Nomor Induk Kependudukan (NIK)</label>

                    <input
                        type="text"
                        id="nik"
                        name="nik"
                        placeholder="Masukkan 16 digit NIK"
                        value="{{ old('nik') }}"
                        maxlength="16"
                        minlength="16"
                        inputmode="numeric"
                        pattern="[0-9]{16}"
                        required
                    >

                    @error('nik')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- TEMPAT LAHIR --}}
                <div class="anggota-form-group">
                    <label for="tempat_lahir">Tempat Lahir</label>

                    <input
                        type="text"
                        id="tempat_lahir"
                        name="tempat_lahir"
                        placeholder="Contoh: Tangerang"
                        value="{{ old('tempat_lahir') }}"
                        required
                    >

                    @error('tempat_lahir')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- TANGGAL LAHIR --}}
                <div class="anggota-form-group">
                    <label for="tanggal_lahir">Tanggal Lahir</label>

                    <input
                        type="date"
                        id="tanggal_lahir"
                        name="tanggal_lahir"
                        value="{{ old('tanggal_lahir') }}"
                        required
                    >

                    @error('tanggal_lahir')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- ALAMAT --}}
                <div class="anggota-form-group full-width">
                    <label for="alamat">Alamat Lengkap</label>

                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="4"
                        placeholder="Masukkan alamat lengkap anggota"
                        required
                    >{{ old('alamat') }}</textarea>

                    @error('alamat')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            {{-- TOMBOL --}}
            <div class="anggota-form-footer">

                <button type="submit" class="btn-simpan-anggota">
                    <i class="bi bi-check-lg"></i>
                    Simpan Anggota
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/anggota-create.css') }}">
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputFoto = document.getElementById('foto');
    const previewContainer = document.getElementById('foto-preview-container');
    const previewImage = document.getElementById('foto-preview');
    const hapusFoto = document.getElementById('hapus-foto');

    if (!inputFoto || !previewContainer || !previewImage || !hapusFoto) {
        return;
    }

    inputFoto.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            previewContainer.style.display = 'none';
            return;
        }

        if (!['image/jpeg', 'image/png', 'image/jpg'].includes(file.type)) {
            alert('Format foto harus JPG, JPEG, atau PNG!');
            this.value = '';
            previewContainer.style.display = 'none';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            previewImage.src = e.target.result;
            previewContainer.style.display = 'block';
        };

        reader.readAsDataURL(file);
    });

    hapusFoto.addEventListener('click', function () {
        inputFoto.value = '';
        previewImage.src = '';
        previewContainer.style.display = 'none';
    });
});
</script>
@endpush