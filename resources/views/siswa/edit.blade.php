@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-800">Edit Data Siswa</h2>
            <a href="{{ route('siswa.index') }}" class="text-gray-500 hover:text-gray-700 transition">&larr; Kembali</a>
        </div>

        <form action="{{ route('siswa.update', $siswa->nisn) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NISN (10 Digit)</label>
                    <input type="text" name="nisn" value="{{ old('nisn', $siswa->nisn) }}" required maxlength="10" 
                        class="w-full px-4 py-2 border rounded-lg focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50" readonly>
                    <p class="text-xs text-gray-500 mt-1">*NISN tidak dapat diubah</p>
                    @error('nisn') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIS (8 Digit)</label>
                    <input type="text" name="nis" value="{{ old('nis', $siswa->nis) }}" required maxlength="8" 
                        class="w-full px-4 py-2 border rounded-lg focus:ring-indigo-500 focus:border-indigo-500 @error('nis') border-red-500 @enderror">
                    @error('nis') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama', $siswa->nama) }}" required 
                        class="w-full px-4 py-2 border rounded-lg focus:ring-indigo-500 focus:border-indigo-500 @error('nama') border-red-500 @enderror">
                    @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                    <select name="id_kelas" required class="w-full px-4 py-2 border rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ old('id_kelas', $siswa->id_kelas) == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }} - {{ $k->kompetensi_keahlian }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_kelas') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                    <input type="text" name="no_telp" value="{{ old('no_telp', $siswa->no_telp) }}" required maxlength="13" 
                        class="w-full px-4 py-2 border rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    @error('no_telp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tarif SPP (Angkatan)</label>
                    <select name="id_spp" required class="w-full px-4 py-2 border rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">-- Pilih Tarif SPP --</option>
                        @foreach($spps as $spp)
                            <option value="{{ $spp->id }}" {{ old('id_spp', $siswa->id_spp) == $spp->id ? 'selected' : '' }}>
                                Tahun {{ $spp->tahun }} - Rp {{ number_format($spp->nominal, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_spp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                    <textarea name="alamat" required rows="3" 
                        class="w-full px-4 py-2 border rounded-lg focus:ring-indigo-500 focus:border-indigo-500">{{ old('alamat', $siswa->alamat) }}</textarea>
                    @error('alamat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-medium py-2 px-6 rounded-lg transition">
                    Update Data Siswa
                </button>
            </div>
        </form>
    </div>
</div>
@endsection