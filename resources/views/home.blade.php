<x-guest-layout>
    <div class="min-h-screen">
        <header class=" shadow-sm mt-4">
            <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h1 class="text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-6xl">
                        Absensi Online STTPU Jakarta
                    </h1>
                    <p class="mt-4 text-xl text-white">
                        Jadwal yang tersedia untuk hari ini,
                        <span class="font-semibold text-sky-400">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }}</span>.
                    </p>
                </div>
            </div>
        </header>

        <main class="py-12" x-data="{ openModalForAcara: null, showToast: false, toastMessage: '' }">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex justify-center items-center">

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">

                    @forelse ($acaraHariIni as $item)
                    <div class="max-w-md mx-auto md:mx-0 w-full">
                        <div class="bg-white rounded-xl shadow-lg p-6 h-full flex flex-col justify-between group-hover:shadow-2xl group-hover:-translate-y-2 transition-all duration-300 ease-in-out">
                            <div>
                                <div class="flex justify-between items-start gap-x-4 mb-4">
                                    <h3 class="text-xl font-bold text-gray-900 leading-tight">{{ $item->nama_acara }}</h3>
                                    @if ($item->status == 'aktif')
                                    <span class="flex-shrink-0 px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Aktif
                                    </span>
                                    @endif
                                </div>
                                <div class="mt-4 space-y-3 text-sm text-gray-700">
                                    <div class="flex items-center">
                                        <svg class="h-5 w-5 text-gray-400 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0M12 12.75h.008v.008H12v-.008Z" />
                                        </svg>
                                        <span>Divisi: <span class="font-medium">{{ $item->divisi_penyelenggara }}</span></span>
                                    </div>
                                    <div class="flex items-center">
                                        <svg class="h-5 w-5 text-gray-400 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                        <span>Ruang: <span class="font-medium">{{ $item->ruang_acara }}</span></span>
                                    </div>
                                    <div class="flex items-center">
                                        <svg class="h-5 w-5 text-gray-400 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                        </svg>
                                        <span>Total Absen: <span class="font-medium">{{ $item->absensi_count }}</span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-8 flex justify-between items-center border-t border-gray-200 pt-4">
                                <button type="button" @click="openModalForAcara = {{ json_encode($item) }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg shadow-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors">
                                    Absen
                                </button>
                                <div class="text-right">
                                    <span class="text-2xl font-bold text-indigo-600">{{ \Carbon\Carbon::parse($item->waktu_acara)->format('H:i') }}</span>
                                    <span class="text-sm text-gray-500">WIB</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-1 md:col-span-2 xl:col-span-3 rounded-lg shadow-sm p-12 text-center">
                        <h3 class="mt-2 text-xl font-semibold text-white">Belum Ada Jadwal</h3>
                        <p class="mt-1 text-sm text-white">Silakan kembali lagi nanti untuk melihat jadwal yang tersedia.</p>
                        <img src="{{ asset('images/empty1.svg') }}" alt="empty" class="w-64 h-64 mx-auto pt-4">
                    </div>
                    @endforelse
                </div>
            </div>

            <div x-show="openModalForAcara" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/75 z-50 flex items-center justify-center p-4" style="display: none;" x-data="signatureModal()">
                <div @click.away="!isLoading && (openModalForAcara = null)" class="bg-white rounded-2xl shadow-xl p-8 w-full max-w-2xl transform transition-all">
                    <div x-show="!isSuccess" x-transition>
                        <div class="text-center mb-6">
                            <h2 class="text-2xl font-bold text-gray-800" x-text="openModalForAcara ? openModalForAcara.nama_acara : ''"></h2>
                            <p class="text-gray-500 mt-1">Form Absensi Peserta</p>
                        </div>
                        <form x-ref="form" @submit.prevent="submitForm()" action="{{ route('absen.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="acara_id" :value="openModalForAcara ? openModalForAcara.id : ''">
                            <div class="space-y-6">
                                <div>
                                    <label for="nama_peserta_modal" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                    <input type="text" name="nama_peserta" id="nama_peserta_modal" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                </div>
                                <div>
                                    <label for="divisi_modal" class="block text-sm font-medium text-gray-700 mb-1">Divisi / Instansi</label>
                                    <input type="text" name="divisi" id="divisi_modal" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                </div>
                                <div>
                                    <label for="email_modal" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input type="email" name="email" id="email_modal" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                </div>
                                <div>
                                    <label for="nomor_telepon_modal" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                                    <input type="text" name="nomor_telepon" id="nomor_telepon_modal" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanda Tangan</label>
                                    <div class="wrapper border border-gray-300 rounded-md">
                                        <canvas x-ref="canvas" class="w-full h-48"></canvas>
                                    </div>
                                    <button type="button" @click="clearSignature()" class="text-sm text-blue-600 hover:underline mt-2">Hapus</button>
                                    <input type="hidden" name="tanda_tangan" x-ref="signatureData">
                                </div>
                            </div>
                            <div class="flex items-center justify-end gap-4 mt-8">
                                <button type="button" @click="openModalForAcara = null" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</button>
                                <button type="submit" :disabled="isLoading" class="w-36 flex justify-center items-center px-4 py-2 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition-colors disabled:opacity-50">
                                    <svg x-show="isLoading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span x-show="!isLoading">Kirim Absensi</span>
                                    <span x-show="isLoading">Mengirim...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                    <div x-show="isSuccess" x-transition class="text-center py-10 flex flex-col items-center">
                        <svg class="h-16 w-16 text-green-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-4 text-2xl font-bold text-gray-900">Absensi Berhasil!</h3>
                        <p class="mt-2 text-gray-600">Terima kasih telah berpartisipasi.</p>
                    </div>
                </div>
            </div>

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
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('signatureModal', () => ({
                signaturePad: null,
                isLoading: false,
                isSuccess: false,
                init() {
                    this.$watch('openModalForAcara', value => {
                        this.$nextTick(() => {
                            this.isSuccess = false;
                            if (value) {
                                const canvas = this.$refs.canvas;
                                canvas.width = canvas.offsetWidth;
                                canvas.height = canvas.offsetHeight;
                                this.signaturePad = new SignaturePad(canvas);
                            }
                        });
                    });
                },
                clearSignature() {
                    if (this.signaturePad) {
                        this.signaturePad.clear();
                    }
                },
                submitForm() {
                    if (this.signaturePad && this.signaturePad.isEmpty()) {
                        alert('Tanda tangan tidak boleh kosong.');
                        return;
                    }
                    this.isLoading = true;
                    const form = this.$refs.form;
                    const formData = new FormData(form);
                    if (this.signaturePad) {
                        formData.set('tanda_tangan', this.signaturePad.toDataURL('image/png'));
                    }
                    fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            },
                            body: formData,
                        })
                        .then(response => {
                            if (!response.ok) {
                                return response.json().then(err => Promise.reject(err));
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                this.openModalForAcara = null;
                                this.toastMessage = data.message;
                                this.showToast = true;
                                setTimeout(() => this.showToast = false, 4000);
                                setTimeout(() => window.location.reload(), 1000);
                            } else {
                                alert(data.message || 'Terjadi kesalahan. Silakan coba lagi.');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            if (error.errors) {
                                let errorMsg = 'Terjadi kesalahan validasi:\n';
                                errorMsg += Object.values(error.errors)[0][0];
                                alert(errorMsg);
                            } else {
                                alert('Terjadi kesalahan koneksi atau server.');
                            }
                        })
                        .finally(() => {
                            this.isLoading = false;
                        });
                }
            }));
        });
    </script>
</x-guest-layout>