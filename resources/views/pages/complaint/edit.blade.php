@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Ubah Penduduk</h1>
    </div>

    <div class="row">
        <div class="col">
            <form action="/resident/{{ $resident->id }}" method="post">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label for="nik">NIK</label>
                            <input type="number" name="nik" id="nik"
                                class="form-control @error('nik') is-invalid @enderror"
                                value="{{ old('nik', $resident->nik) }}">
                            @error('nik')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="name"> Nama Lengkap</label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $resident->name) }}">
                            @error('name')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="gender">Jenis Kelamin</label>

                            @php
                                $genders = [
                                    (object) ['label' => 'Laki-Laki', 'value' => 'male'],
                                    (object) ['label' => 'Perempuan', 'value' => 'female'],
                                ];
                            @endphp

                            <select name="gender" id="gender"
                                class="form-control @error('gender') is-invalid @enderror">

                                <option value="">-- Pilih Jenis Kelamin --</option>

                                @foreach ($genders as $item)
                                    <option value="{{ $item->value }}"
                                        {{ old('gender', $resident->gender) == $item->value ? 'selected' : '' }}>
                                        {{ $item->label }}
                                    </option>
                                @endforeach
                            </select>

                            @error('gender')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="birth_date"> Tanggal Lahir</label>
                            <input type="date" name="birth_date" id="birth_date"
                                class="form-control @error('birth_date') is-invalid @enderror"
                                value="{{ old('birth_date', $resident->birth_date) }}">
                            @error('birth_date')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="birth_place"> Tempat Lahir </label>
                            <input type="text" name="birth_place" id="birth_place"
                                class="form-control @error('birth_place') is-invalid @enderror"
                                value="{{ old('birth_place', $resident->birth_place) }}">
                            @error('birth_place')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="address"> Alamat </label>
                            <textarea name="address" id="address" cols="30" rows="10"
                                class="form-control @error('address') is-invalid @enderror">{{ old('address', $resident->address) }}</textarea>
                            @error('address')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="religion">Agama</label>
                            <select name="religion" id="religion"
                                class="form-control @error('religion') is-invalid @enderror">
                                <option value="">-- Pilih Agama --</option>

                                <option value="Islam"
                                    {{ old('religion', $resident->religion) == 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Kristen"
                                    {{ old('religion', $resident->religion) == 'Kristen' ? 'selected' : '' }}>Kristen
                                </option>
                                <option value="Katholik"
                                    {{ old('religion', $resident->religion) == 'Katholik' ? 'selected' : '' }}>Katholik
                                </option>
                                <option value="Hindu"
                                    {{ old('religion', $resident->religion) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Budha"
                                    {{ old('religion', $resident->religion) == 'Budha' ? 'selected' : '' }}>Budha</option>
                                <option value="Konghucu"
                                    {{ old('religion', $resident->religion) == 'Konghucu' ? 'selected' : '' }}>Konghucu
                                </option>
                                <option value="Lainnya"
                                    {{ old('religion', $resident->religion) == 'Lainnya' ? 'selected' : '' }}>Lainnya
                                </option>
                            </select>

                            @error('religion')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="marital_status"> Status Perkawinan</label>
                            <select name="marital_status" id="marital_status"
                                class="form-control @error('marital_status') is-invalid @enderror">
                                <option value="">-- Pilih Status --</option>
                                <option value="single"
                                    {{ old('marital_status', $resident->marital_status) == 'single' ? 'selected' : '' }}>
                                    Belum Menikah
                                </option>
                                <option value="married"
                                    {{ old('marital_status', $resident->marital_status) == 'married' ? 'selected' : '' }}>
                                    Menikah
                                </option>
                                <option value="divorced"
                                    {{ old('marital_status', $resident->marital_status) == 'divorced' ? 'selected' : '' }}>
                                    Cerai
                                </option>
                                <option value="widowed"
                                    {{ old('marital_status', $resident->marital_status) == 'widowed' ? 'selected' : '' }}>
                                    Janda/Duda
                                </option>
                            </select>
                            @error('marital_status')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="occupation"> Pekerjaan </label>
                            <input type="text" name="occupation" id="occupation"
                                class="form-control @error('occupation') is-invalid @enderror"
                                value="{{ old('occupation', $resident->occupation) }}">
                            @error('occupation')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="phone"> Telepon </label>
                            <input type="text" inputmode="numeric" name="phone" id="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $resident->phone) }}">
                            @error('phone')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="status"> Status</label>
                            <select name="status" id="status"
                                class="form-control @error('status') is-invalid @enderror">
                                <option value="">-- Pilih Status --</option>
                                <option value="active"
                                    {{ old('status', $resident->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="moved" 
                                    {{ old('status', $resident->status ) == 'moved' ? 'selected' : '' }}>Pindah</option>
                                <option value="deceased" 
                                    {{ old('status', $resident->status) == 'deceased' ? 'selected' : '' }}>Almarhum
                                </option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-end" style="gap: 10px;">
                            <a href="/resident" class="btn btn-secondary">
                                Kembali
                            </a>
                            <button type="submit" class="btn btn-warning">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
@endsection
