@extends('layouts.app')

@section('title', 'Edit Anggota - SIPRA')
@section('header-title', 'EDIT ANGGOTA')
@section('header-description', 'Perbarui data anggota perpustakaan.')
@section('header-icon', 'bi bi-pencil-square')

@section('header-actions')
    <a href="{{ route('anggota.index') }}" class="edit-back-link">
        <i class="bi bi-arrow-left"></i>
        Kembali
    </a>
@endsection

@section('content')

<div class="anggota-form-container">

    <div class="anggota-form-card">

        <form action="{{ route('anggota.update', $anggota->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="anggota-form-grid">

                {{-- NAMA --}}
                <div class="anggota-form-group full-width">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $anggota->nama) }}"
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
                        value="{{ old('nik', $anggota->nik) }}"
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
                        value="{{ old('tempat_lahir', $anggota->tempat_lahir) }}"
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
                        value="{{ old('tanggal_lahir', $anggota->tanggal_lahir->format('Y-m-d')) }}"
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
                        required
                    >{{ old('alamat', $anggota->alamat) }}</textarea>

                    @error('alamat')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>
</div>

        {{-- FOTO ANGGOTA --}}
<div class="anggota-foto-group">
    <label for="foto">Foto Anggota</label>

    {{-- FOTO LAMA --}}
    @if ($anggota->foto)
        <div class="foto-lama-container" id="foto-lama-container">
            <img
                src="{{ asset('images/anggota/' . $anggota->foto) }}"
                alt="Foto Anggota"
                class="foto-lama"
            >
            <small>Foto saat ini</small>
        </div>
    @endif

    {{-- UPLOAD FOTO BARU --}}
    <div class="foto-upload-wrapper">
        <input
            type="file"
            name="foto"
            id="foto"
            accept="image/jpeg,image/png,image/jpg"
        >
    </div>

    <small class="foto-hint">
        Format foto: JPG, JPEG, atau PNG. Kosongkan jika tidak ingin mengganti foto.
    </small>

    {{-- PREVIEW FOTO BARU --}}
    <div id="foto-preview-container" class="foto-preview-container" style="display: none;">
        <img id="foto-preview" src="" alt="Preview Foto Baru">

        <div class="foto-preview-info">
            <span>Preview Foto Baru</span>

            <button type="button" id="hapus-foto" class="btn-hapus-foto">
                <i class="bi bi-trash"></i> Batal Ganti
            </button>
        </div>
    </div>

    @error('foto')
        <small class="form-error">{{ $message }}</small>
    @enderror
</div>

            {{-- TOMBOL --}}
            <div class="anggota-form-footer">

                <button type="submit" class="btn-simpan-anggota">
                    <i class="bi bi-check-lg"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

{{-- CSS HALAMAN EDIT --}}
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