<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-g">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Absensi: {{ $rapat->nama_rapat }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="container mx-auto max-w-2xl py-12 px-4">
        <div class="bg-white p-8 rounded-2xl shadow-lg">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">{{ $rapat->nama_rapat }}</h1>
                <p class="text-gray-500 mt-2">{{ \Carbon\Carbon::parse($rapat->waktu_rapat)->isoFormat('dddd, D MMMM YYYY') }}</p>
            </div>

            <form id="attendance-form" action="{{ route('absen.store') }}" method="POST">
                @csrf
                <input type="hidden" name="rapat_id" value="{{ $rapat->id }}">

                <div class="mb-4">
                    <label for="nama_peserta" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_peserta" id="nama_peserta" class="block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>

                <div class="mb-6">
                    <label for="divisi" class="block text-sm font-medium text-gray-700 mb-1">Divisi / Instansi</label>
                    <input type="text" name="divisi" id="divisi" class="block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>

                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="text" name="email" id="email" class="block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>

                <div class="mb-6">
                    <label for="nomor_telepon" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="nomor_telepon" id="nomor_telepon" class="block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>

                <div class="mb-6">
                    <label for="divisi" class="block text-sm font-medium text-gray-700 mb-1">Divisi / Instansi</label>
                    <input type="text" name="divisi" id="divisi" class="block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanda Tangan</label>
                    <div class="wrapper border border-gray-300 rounded-md">
                        <canvas id="signature-pad" class="w-full h-48"></canvas>
                    </div>
                    <button type="button" id="clear-button" class="text-sm text-blue-600 hover:underline mt-2">Hapus Tanda Tangan</button>
                    <input type="hidden" name="tanda_tangan" id="signature-data">
                </div>

                <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-indigo-700 transition duration-300">
                    Kirim Absensi
                </button>
            </form>
        </div>
    </div>

    {{-- Library Signature Pad --}}
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

    <script>
        const canvas = document.getElementById('signature-pad');
        // Atur ukuran canvas agar sesuai dengan display-nya untuk kualitas goresan yang baik
        canvas.width = canvas.offsetWidth;
        canvas.height = canvas.offsetHeight;

        const signaturePad = new SignaturePad(canvas);
        const clearButton = document.getElementById('clear-button');
        const form = document.getElementById('attendance-form');
        const signatureDataInput = document.getElementById('signature-data');

        clearButton.addEventListener('click', () => {
            signaturePad.clear();
        });

        form.addEventListener('submit', (event) => {
            if (signaturePad.isEmpty()) {
                alert("Tanda tangan tidak boleh kosong.");
                event.preventDefault(); // Mencegah form dikirim
            } else {
                // Simpan data gambar TTD (format Base64) ke input tersembunyi
                signatureDataInput.value = signaturePad.toDataURL('image/png');
            }
        });
    </script>

</body>

</html>