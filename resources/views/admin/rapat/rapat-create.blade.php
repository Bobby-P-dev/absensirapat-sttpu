@if ($errors->any())
<div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
    <div class="font-bold">Error!</div>
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">

    <div>
        {{-- Ini sudah benar --}}
        <x-input-label for="nama_acara" value="Judul Acara" />
        <x-text-input
            id="nama_acara"
            name="nama_acara"
            type="text"
            class="mt-1 block w-full"
            :value="old('nama_acara', $acara->nama_acara ?? '')"
            required />
        <x-input-error class="mt-2" :messages="$errors->get('nama_acara')" />
    </div>

    <div>
        {{-- Ini sudah benar --}}
        <x-input-label for="divisi_penyelenggara" value="Divisi Penyelenggara" />
        <x-text-input
            id="divisi_penyelenggara"
            name="divisi_penyelenggara"
            type="text"
            class="mt-1 block w-full"
            :value="old('divisi_penyelenggara', $acara->divisi_penyelenggara ?? '')"
            required />
        <x-input-error class="mt-2" :messages="$errors->get('divisi_penyelenggara')" />
    </div>

    <div>
        {{-- DIUBAH TOTAL --}}
        <x-input-label for="ruang_acara" value="Ruang Acara" />
        <x-text-input
            id="ruang_acara"
            name="ruang_acara"
            type="text"
            class="mt-1 block w-full"
            :value="old('ruang_acara', $acara->ruang_acara ?? '')" /> {{-- required saya hapus jika ini nullable --}}
        <x-input-error class="mt-2" :messages="$errors->get('ruang_acara')" />
    </div>

    <div>
        {{-- DIUBAH TOTAL --}}
        <x-input-label for="waktu_acara" value="Waktu Acara" />
        <x-text-input
            id="waktu_acara"
            name="waktu_acara"
            type="datetime-local"
            class="mt-1 block w-full"
            :value="old('waktu_acara', $acara->waktu_acara ?? '')"
            required />
        <x-input-error class="mt-2" :messages="$errors->get('waktu_acara')" />
    </div>

    <div>
        {{-- Ini sudah benar --}}
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="block w-full mt-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            <option value="aktif" @selected(old('status', $acara->status ?? '') == 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $acara->status ?? '') == 'nonaktif')>Nonaktif</option>
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('status')" />
    </div>

</div>