<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manajemen Rapat') }}
        </h2>
    </x-slot>

    <div class="flex justify-end gap-2 items-center mb-4 p-4 border-b-2 ">
        <div class="relative">
            {{-- Ikon Search (diletakkan di atas input) --}}
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                </svg>
            </div>

            {{-- Input Search --}}
            <input type="text"
                class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-full bg-white focus:ring-blue-500 focus:border-blue-500"
                placeholder="Cari Rapat...">
        </div>
        <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'create-rapat-modal')" class="border rounded-full px-4 py-2 flex items-center
        bg-indigo-500 hover:bg-indigo-700 text-white">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
        </button>
    </div>

    {{-- Kode modal Anda tidak diubah --}}
    <div x-data="{ show: @js($errors->isNotEmpty()) }"
        x-show="show"
        x-on:open-modal.window="$event.detail === 'create-rapat-modal' ? show = true : null"
        x-on:close.stop="show = false"
        x-on:keydown.escape.window="show = false"
        class="fixed inset-0 bg-black/75 z-50 flex items-center justify-center p-4"
        style="display: none;">

        <div @click.away="show = false" class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-2xl">
            <form method="post" action="{{ route('admin.rapat.store') }}">
                @csrf
                <h2 class="text-lg font-medium text-gray-900">
                    {{ __('Buat Rapat Baru') }}
                </h2>
                @include('admin.rapat.rapat-create')
                <div class="mt-6 flex justify-end">
                    <x-secondary-button type="button" x-on:click="show = false">
                        {{ __('Batal') }}
                    </x-secondary-button>
                    <x-primary-button class="ms-3">
                        {{ __('Simpan Rapat') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>

    {{-- PERUBAHAN 1: Tambahkan state dan pemicu Alpine.js di sini --}}
    <div class="py-12"
        x-data="{ showToast: false, toastMessage: '' }"
        x-init="
            @if (session('success'))
                showToast = true;
                toastMessage = '{{ session('success') }}';
                setTimeout(() => showToast = false, 4000);
            @endif
         ">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- PERUBAHAN UTAMA DI SINI --}}
            {{-- Tambahkan div pembungkus untuk tabel yang responsif --}}
            <div class="relative overflow-x-auto shadow-md sm:rounded-lg bg-white">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">Judul Rapat</th>
                            <th scope="col" class="px-6 py-3">Waktu</th>
                            <th scope="col" class="px-6 py-3">Status</th>
                            <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- PERULANGAN DATA DIMULAI DI SINI --}}
                        @forelse ($rapat as $item)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ $item->nama_rapat }}
                                <p class="text-xs font-normal text-gray-500">{{ $item->divisi_penyelenggara }} - {{ $item->ruang_rapat }}</p>
                            </th>
                            <td class="px-6 py-4">
                                {{ \Carbon\Carbon::parse($item->waktu_rapat)->isoFormat('D MMM YYYY, HH:mm') }}
                            </td>
                            <td class="px-6 py-4" x-data="{ status: '{{ $item->status }}' }">
                                {{-- Toggle Switch untuk Status --}}
                                <button type="button" @click=" fetch('{{ route('admin.rapat.toggleStatus', $item) }}', { method: 'PATCH', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} }).then(res => res.json()).then(data => status = data.status) " :class="status === 'aktif' ? 'bg-indigo-600' : 'bg-gray-200'" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out">
                                    <span :class="status === 'aktif' ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                                </button>
                            </td>
                            <td class="px-2 py-4">
                                {{-- Gunakan flexbox untuk layout responsif --}}
                                <div class="flex flex-col sm:flex-row items-center justify-center gap-2">
                                    <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'edit-rapat-modal-{{ $item->id }}')" class="px-4 py-2 text-xs font-medium text-center text-white bg-indigo-600 rounded-full hover:bg-indigo-700 w-full sm:w-auto">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                    </button>
                                    <a href="{{ route('admin.rapat.export', $item) }}"
                                        class="px-4 py-2 text-xs font-medium text-center text-white bg-green-600 rounded-full hover:bg-green-700 w-full sm:w-auto">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                        </svg>
                                    </a>
                                    <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'delete-rapat-modal-{{ $item->id }}')" class="px-4 py-2 text-xs font-medium text-center text-white bg-red-600 rounded-full hover:bg-red-700 w-full sm:w-auto">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- modal edit rapat -->
                        <div x-data="{ show: @js($errors->isNotEmpty() && session('edit_rapat_id') == $item->id) }"
                            x-show="show"
                            x-on:open-modal.window="$event.detail === 'edit-rapat-modal-{{ $item->id }}' ? show = true : null"
                            x-on:close.stop="show = false"
                            x-on:keydown.escape.window="show = false"
                            class="fixed inset-0 bg-black/75 z-50 flex items-center justify-center p-4"
                            style="display: none;">

                            <div @click.away="show = false" class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-2xl">
                                <form method="post" action="{{ route('admin.rapat.update', $item) }}">
                                    @csrf
                                    @method('patch')

                                    <h2 class="text-lg font-medium text-gray-900">
                                        Edit Rapat: {{ $item->nama_rapat }}
                                    </h2>

                                    {{-- Ganti 'rapat-edit' menjadi '_form' yang lebih reusable --}}
                                    @include('admin.rapat.rapat-edit', ['rapat' => $item])

                                    <div class="mt-6 flex justify-end">
                                        <x-secondary-button type="button" x-on:click="show = false">
                                            Batal
                                        </x-secondary-button>
                                        <x-primary-button class="ms-3">
                                            Simpan Perubahan
                                        </x-primary-button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- delete modal -->
                        <div x-data="{ show: false }"
                            x-show="show"
                            x-on:open-modal.window="$event.detail === 'delete-rapat-modal-{{ $item->id }}' ? show = true : null"
                            x-on:close.stop="show = false"
                            x-on:keydown.escape.window="show = false"
                            class="fixed inset-0 bg-black/75 z-50 flex items-center justify-center p-4"
                            style="display: none;">

                            <div @click.away="show = false" class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-lg text-left">
                                <form method="post" action="{{ route('admin.rapat.destroy', $item) }}">
                                    @csrf
                                    @method('delete')

                                    <h2 class="text-lg font-medium text-gray-900">
                                        Apakah Anda yakin ingin menghapus rapat ini?
                                    </h2>

                                    <p class="mt-1 text-sm text-gray-600">
                                        Sekali data rapat <span class="font-bold">"{{ $item->nama_rapat }}"</span> dihapus, semua data absensi yang terkait juga akan ikut terhapus. Aksi ini tidak dapat dibatalkan.
                                    </p>

                                    <div class="mt-6 flex justify-end">
                                        <x-secondary-button type="button" x-on:click="show = false">
                                            Batal
                                        </x-secondary-button>

                                        <x-danger-button class="ms-3">
                                            Ya, Hapus Rapat
                                        </x-danger-button>
                                    </div>
                                </form>
                            </div>
                            @empty
                            {{-- TAMPILAN JIKA DATA KOSONG --}}
                            <tr class="bg-white border-b dark:bg-gray-800">
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                    Belum ada data rapat.
                                </td>
                            </tr>
                            @endforelse
                            {{-- PERULANGAN DATA BERAKHIR DI SINI --}}
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $rapat->links() }}
            </div>
        </div>

        {{-- PERUBAHAN 3: Tambahkan HTML untuk notifikasi toast di sini --}}
        <div x-show="showToast"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="transform opacity-0 translate-y-2"
            x-transition:enter-end="transform opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="transform opacity-100 translate-y-0"
            x-transition:leave-end="transform opacity-0 translate-y-2"
            class="fixed bottom-5 right-5 bg-gray-800 text-white px-6 py-3 rounded-lg shadow-lg flex items-center z-50"
            style="display: none;">
            <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span x-text="toastMessage" class="ms-3 font-semibold"></span>
        </div>
    </div>
</x-app-layout>