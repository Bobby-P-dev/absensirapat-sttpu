<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center pt-6 sm:pt-0">
        <div class="text-center text-white">

            <p class="text-2xl md:text-3xl font-semibold mt-4">
                Halaman Tidak Ditemukan
            </p>

            <img src="{{ asset('images/404.svg') }}" alt="Not Found" class="w-50 h-50 mx-auto mt-8">
            <div class="mt-8">
                <a href="{{ route('home') }}" {{-- Asumsi Anda punya route 'home' --}}
                    class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-lg font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors">
                    Kembali ke Halaman Utama
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>