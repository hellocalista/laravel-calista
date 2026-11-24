
@extends('layouts.admin.app')

@section('content')
    <!-- start main content -->
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('user.index') }}">User</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Tambah User
                </li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between w-100 flex-wrap">
            <div class="mb-3 mb-lg-0">
                <h1 class="h4">Tambah User</h1>
                <p class="mb-0">Form untuk menambahkan data user baru.</p>
            </div>

            <div>
                <a href="{{ route('user.index') }}"
                    class="btn btn-outline-gray-600">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow mb-4">
                <div class="card-body">

                    <form action="{{ route('user.store') }}" method="POST">
                        @csrf

                        <div class="row">

                            <!-- Nama -->
                            <div class="col-md-6 mb-3">
                                <label for="name">Name</label>
                                <input
                                    class="form-control @error('name') is-invalid @enderror"
                                    id="name"
                                    name="name"
                                    type="text"
                                    placeholder="Masukkan nama lengkap"
                                    value="{{ old('name') }}"
                                    required>

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label for="email">Email</label>
                                <input
                                    class="form-control @error('email') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    type="email"
                                    placeholder="name@company.com"
                                    value="{{ old('email') }}"
                                    required>

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="row">

                            <!-- Password -->
                            <div class="col-md-6 mb-3">
                                <label for="password">Password</label>
                                <input
                                    class="form-control @error('password') is-invalid @enderror"
                                    id="password"
                                    name="password"
                                    type="password"
                                    placeholder="Masukkan password"
                                    required>

                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Konfirmasi Password -->
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation">
                                    Confirm Password
                                </label>
                                <input
                                    class="form-control"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    type="password"
                                    placeholder="Ulangi password"
                                    required>
                            </div>

                        </div>

                        <!-- Role -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="role">Role</label>

                                <select
                                    class="form-select @error('role') is-invalid @enderror"
                                    id="role"
                                    name="role"
                                    required>

                                    <option value="">-- Pilih Role --</option>

                                    <option value="Super Admin"
                                        {{ old('role') == 'Super Admin' ? 'selected' : '' }}>
                                        Super Admin
                                    </option>

                                    <option value="Pelanggan"
                                        {{ old('role') == 'Pelanggan' ? 'selected' : '' }}>
                                        Pelanggan
                                    </option>

                                    <option value="Mitra"
                                        {{ old('role') == 'Mitra' ? 'selected' : '' }}>
                                        Mitra
                                    </option>

                                </select>

                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Tombol -->
                        <div class="mt-3">
                            <button class="btn btn-gray-800 mt-2" type="submit">
                                Simpan
                            </button>

                            <button class="btn btn-outline-gray-400 mt-2" type="reset">
                                Batal
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
    <!-- end main content -->
@endsection
