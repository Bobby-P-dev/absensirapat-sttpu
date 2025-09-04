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

{{-- PERUBAHAN UTAMA: Ganti 'space-y-6' menjadi 'grid' --}}
<div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">

    <div>
        <x-input-label for="nama_rapat" value="Judul Rapat" />
        <x-text-input id="nama_rapat" name="nama_rapat" type="text" class="mt-1 block w-full" :value="old('nama_rapat', $rapat->nama_rapat ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('nama_rapat')" />
    </div>

    <div>
        <x-input-label for="divisi_penyelenggara" value="Divisi Penyelenggara" />
        <x-text-input id="divisi_penyelenggara" name="divisi_penyelenggara" type="text" class="mt-1 block w-full" :value="old('divisi_penyelenggara', $rapat->divisi_penyelenggara ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('divisi_penyelenggara')" />
    </div>

    <div>
        <x-input-label for="ruang_rapat" value="Ruang Rapat" />
        <x-text-input id="ruang_rapat" name="ruang_rapat" type="text" class="mt-1 block w-full" :value="old('ruang_rapat', $rapat->ruang_rapat ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('ruang_rapat')" />
    </div>

    <div>
        <x-input-label for="waktu_rapat" value="Waktu Rapat" />
        <x-text-input id="waktu_rapat" name="waktu_rapat" type="datetime-local" class="mt-1 block w-full" :value="old('waktu_rapat', $rapat->waktu_rapat ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('waktu_rapat')" />
    </div>

    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="block w-full mt-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            <option value="aktif" @selected(old('status', $rapat->status ?? '') == 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $rapat->status ?? '') == 'nonaktif')>Nonaktif</option>
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('status')" />
    </div>

</div>