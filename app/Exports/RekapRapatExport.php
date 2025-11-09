<?php

namespace App\Exports;

use App\Models\Absensi;
use App\Models\Acara;
use App\Models\Rapat;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class RekapRapatExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithDrawings,
    WithColumnWidths,
    WithEvents,
    WithCustomStartCell
{
    protected Acara $rapat;
    protected $absensiData;
    protected $tempFiles = [];

    public function __construct(Acara $rapat)
    {
        $this->rapat = $rapat;
        $this->absensiData = Absensi::where('acara_id', $this->rapat->id)->get();
    }

    public function collection()
    {
        return $this->absensiData;
    }

    public function startCell(): string
    {
        return 'A3';
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Peserta',
            'Divisi / Instansi',
            'Waktu Absen',
            'Email',
            'Nomor telepon',
            'Tanda Tangan',
        ];
    }

    /** @param Absensi $absensi */
    public function map($absensi): array
    {
        return [
            '',
            $absensi->nama_peserta,
            $absensi->divisi,
            $absensi->created_at->isoFormat('D MMMM YYYY, HH:mm'),
            $absensi->email,
            $absensi->nomor_telepon,
            '',
        ];
    }

    public function drawings()
    {
        $drawings = [];
        $rowNumber = 4;

        foreach ($this->absensiData as $absensi) {
            if (!empty($absensi->tanda_tangan)) {
                $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $absensi->tanda_tangan));

                // --- PERUBAHAN UTAMA DI SINI ---
                // 1. Buat file unik di folder temporer sistem
                $tempFilePath = tempnam(sys_get_temp_dir(), 'signature');

                // 2. Tulis data gambar ke file temporer tersebut
                file_put_contents($tempFilePath, $imageData);

                // Lacak file ini untuk dihapus nanti
                $this->tempFiles[] = $tempFilePath;

                $drawing = new Drawing();
                $drawing->setName('Signature');
                $drawing->setDescription('Tanda Tangan Peserta');
                // 3. Gunakan path ke file temporer
                $drawing->setPath($tempFilePath);
                $drawing->setHeight(50);
                $drawing->setCoordinates('G' . $rowNumber);

                $drawings[] = $drawing;
            }
            $rowNumber++;
        }
        return $drawings;
    }

    public function columnWidths(): array
    {
        // PERBAIKAN: Menambahkan lebar untuk 7 kolom (A-G)
        return [
            'A' => 5,   // No
            'B' => 35,  // Nama
            'C' => 30,  // Divisi
            'D' => 25,  // Waktu Absen
            'E' => 30,  // Email
            'F' => 25,  // Nomor Telepon
            'G' => 40,  // Tanda Tangan
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $this->absensiData->count() + 3;
        return [
            4 => ['font' => ['bold' => true]],
            'A4:E' . $lastRow => [
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                    ]
                ]
            ]
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:G2');
                $sheet->setCellValue('A1', 'Daftar Hadir ' . $this->rapat->nama_acara); // Menggunakan nama_rapat

                // 2. Styling Judul
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

                // 3. Styling Header Kolom (sekarang di baris 3)
                $sheet->getStyle('3')->getFont()->setBold(true);
                $sheet->getStyle('3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // 4. Atur tinggi baris & nomor urut untuk data (sekarang mulai dari baris 4)
                $totalRows = $this->absensiData->count() + 3; // +3 karena header di baris 3
                for ($row = 4; $row <= $totalRows; $row++) {
                    $sheet->getRowDimension($row)->setRowHeight(40);
                    $sheet->setCellValue('A' . $row, $row - 3);
                }
            },
        ];
    }
}
