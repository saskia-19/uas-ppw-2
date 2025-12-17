@extends('base')

@section('title', 'Tambah Pegawai')
@section('menupegawai', 'underline decoration-4 underline-offset-7')

@section('content')
<section class="p-6 bg-white rounded-xl shadow-sm min-h-[50vh] max-w-screen-md mx-auto my-8">
    @include('components.alert')
    
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-extrabold text-slate-800">Tambah Data Pegawai</h1>
        <p class="text-slate-500 mt-2">Lengkapi formulir di bawah untuk menambahkan pegawai baru.</p>
    </div>
    
    <form action="{{ route('pegawai.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Pekerjaan --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pekerjaan <span class="text-red-500">*</span></label>
                <select name="pekerjaan_id" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition-all" required>
                    <option value="">Pilih Pekerjaan</option>
                    @foreach($pekerjaans as $p)
                    <option value="{{ $p->id }}" {{ old('pekerjaan_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama }}
                    </option>
                    @endforeach
                </select>
                @error('pekerjaan_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- Nama Lengkap --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama') }}" 
                        placeholder="Contoh: Budi Santoso"
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition-all" 
                        required>
                @error('nama')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Email --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" 
                        placeholder="nama@perusahaan.com"
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition-all" 
                        required>
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- Jenis Kelamin --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Kelamin <span class="text-red-500">*</span></label>
                <div class="flex gap-6 py-2">
                    <label class="flex items-center cursor-pointer group">
                        <input type="radio" name="gender" value="male" {{ old('gender') == 'male' ? 'checked' : '' }} 
                                class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500" required>
                        <span class="ml-2 text-sm text-gray-600 group-hover:text-gray-900">Laki-laki</span>
                    </label>
                    <label class="flex items-center cursor-pointer group">
                        <input type="radio" name="gender" value="female" {{ old('gender') == 'female' ? 'checked' : '' }} 
                                class="w-4 h-4 text-pink-600 border-gray-300 focus:ring-blue-500" required>
                        <span class="ml-2 text-sm text-gray-600 group-hover:text-gray-900">Perempuan</span>
                    </label>
                </div>
                @error('gender')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        {{-- Status Aktif --}}
        <div class="bg-gray-50 p-4 rounded-lg">
            <label class="inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }} 
                        class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                <span class="ml-3 text-sm font-medium text-gray-700">Status Pegawai Aktif</span>
            </label>
        </div>

        <hr class="border-gray-100">

        {{-- Captcha Section --}}
        <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
            <label class="block text-sm font-bold text-slate-700 mb-3 uppercase tracking-wider">Verifikasi Keamanan</label>
            <div class="flex items-center gap-4 flex-wrap">
                <div class="captcha-img bg-white p-2 rounded border border-gray-200 shadow-inner">
                    {!! captcha_img('flat') !!}
                </div>
                <button type="button" 
                        class="p-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 shadow-sm transition-all"
                        onclick="refreshCaptcha()"
                        title="Refresh Captcha">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </button>
            </div>
            <input type="text"
                   name="captcha"
                   class="mt-3 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('captcha') border-red-500 @enderror"
                   placeholder="Masukkan kode di atas">
            @error('captcha')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Form Actions --}}
        <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-gray-100">
            <button type="reset" class="order-3 sm:order-1 px-5 py-2.5 text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-all">
                Reset
            </button>
            <a href="{{ route('pegawai.index') }}" class="order-2 sm:order-2 px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 text-center transition-all">
                Batal
            </a>
            <button type="submit" class="order-1 sm:order-3 px-8 py-2.5 text-sm font-bold text-white bg-green-600 rounded-lg hover:bg-green-700 shadow-md shadow-green-200 transition-all">
                Simpan Data
            </button>
        </div>
    </form>
</section>

<script>
function refreshCaptcha() {
    fetch("{{ route('captcha.refresh') }}")
        .then(res => res.json())
        .then(data => {
            document.querySelector('.captcha-img').innerHTML = data.captcha;
        });
}
</script>
@endsection