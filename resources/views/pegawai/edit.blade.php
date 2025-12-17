@extends('base')

@section('title', 'Edit Pegawai')
@section('menupegawai', 'underline decoration-4 underline-offset-7')

@section('content')
<section class="p-4 bg-white rounded-lg min-h-[50vh]">
    @include('components.alert')
    
    <h1 class="text-3xl font-bold text-[#C0392B] mb-6 text-center">Edit Data Pegawai</h1>
    
    <div class="mx-auto max-w-screen-md">
        <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan *</label>
                    <select name="pekerjaan_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" required>
                        <option value="">Pilih Pekerjaan</option>
                        @foreach($pekerjaans as $p)
                        <option value="{{ $p->id }}" {{ $pegawai->pekerjaan_id == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }}
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                    <input type="text" name="nama" value="{{ old('nama', $pegawai->nama) }}" 
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" 
                           required>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $pegawai->email) }}" 
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" 
                           required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin *</label>
                    <div class="flex gap-4 mt-2">
                        <label class="inline-flex items-center">
                            <input type="radio" name="gender" value="male" {{ $pegawai->gender == 'male' ? 'checked' : '' }} class="mr-2" required>
                            <span class="text-sm">Laki-laki</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="gender" value="female" {{ $pegawai->gender == 'female' ? 'checked' : '' }} class="mr-2" required>
                            <span class="text-sm">Perempuan</span>
                        </label>
                    </div>
                </div>
            </div>
            
            <div>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ $pegawai->is_active ? 'checked' : '' }} class="mr-2">
                    <span class="text-sm text-gray-700">Status Aktif</span>
                </label>
            </div>
            
            <div class="flex justify-end gap-2 pt-4">
                <a href="{{ route('pegawai.index') }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 cursor-pointer">
                    Batal
                </a>
                <button type="reset" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 cursor-pointer">
                    Reset
                </button>
                <button type="submit" class="rounded-md bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700 cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</section>
@endsection