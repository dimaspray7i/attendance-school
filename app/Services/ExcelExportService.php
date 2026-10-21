<?php

namespace App\Services;

use App\Models\ParentProfile;
use App\Models\Student;
use App\Models\StudentSubmission;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExcelExportService
{
    /**
     * Style presets for professional look & feel.
     */
    protected function getHeaderStyle(string $bgColor = '2D5BFF'): array
    {
        return [
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size'  => 10,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'wrapText'   => true,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => $bgColor],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'D0D5DD'],
                ],
            ],
        ];
    }

    protected function getRowBorder(): array
    {
        return [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'E4E7EC'],
                ],
            ],
        ];
    }

    /**
     * Auto size all columns on an active sheet.
     */
    protected function autoSizeColumns($sheet, int $maxColIndex): void
    {
        for ($col = 1; $col <= $maxColIndex; $col++) {
            $sheet->getColumnDimensionByColumn($col)->setAutoSize(true);
        }
    }

    /**
     * Stream spreadsheet to browser as XLSX download.
     */
    public function streamDownload(Spreadsheet $spreadsheet, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control'       => 'max-age=0',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    // =========================================================================
    // 1. EXPORT DATA SISWA (Resmi)
    // =========================================================================
    public function exportStudents(Collection $students, string $title = 'Data Siswa Resmi'): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Siswa');

        // Freeze top header row
        $sheet->freezePane('A2');

        $headers = [
            'No',
            'NIS',
            'NISN',
            'Nama Lengkap',
            'Nama Panggilan',
            'Kelas',
            'Jurusan',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'No. HP Siswa',
            'Email Akun Siswa',
            'Username Login',
            'Status Siswa',
            'NIK Wali Murid',
            'Nama Wali Murid',
            'Hubungan',
            'No. HP Wali',
            'Alamat Domisili',
        ];

        // Write Headers
        foreach ($headers as $colIdx => $header) {
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIdx + 1) . '1', $header);
        }
        $sheet->getStyle('A1:S1')->applyFromArray($this->getHeaderStyle('1E293B'));
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Write Data Rows
        $rowNum = 2;
        foreach ($students as $index => $st) {
            $wali = $st->primaryParent ?? $st->parents?->first();

            $sheet->setCellValue('A' . $rowNum, $index + 1);
            $sheet->setCellValueExplicit('B' . $rowNum, (string) $st->nis, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('C' . $rowNum, (string) ($st->nisn ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('D' . $rowNum, $st->full_name);
            $sheet->setCellValue('E' . $rowNum, $st->nickname ?? '-');
            $sheet->setCellValue('F' . $rowNum, $st->schoolClass->name ?? '-');
            $sheet->setCellValue('G' . $rowNum, $st->schoolClass->major->name ?? '-');
            $sheet->setCellValue('H' . $rowNum, $st->gender === 'L' ? 'Laki-laki' : 'Perempuan');
            $sheet->setCellValue('I' . $rowNum, $st->birth_place ?? '-');
            $sheet->setCellValue('J' . $rowNum, $st->birth_date ? $st->birth_date->format('Y-m-d') : '-');
            $sheet->setCellValueExplicit('K' . $rowNum, (string) ($st->phone ?? '-'), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('L' . $rowNum, $st->user->email ?? '-');
            $sheet->setCellValueExplicit('M' . $rowNum, (string) ($st->user->username ?? $st->nisn ?? $st->nis), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('N' . $rowNum, ucfirst($st->status));
            $sheet->setCellValueExplicit('O' . $rowNum, (string) ($st->parent_nik ?? $wali?->nik ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('P' . $rowNum, $wali?->full_name ?? '-');
            $sheet->setCellValue('Q' . $rowNum, ucfirst($wali?->relationship ?? '-'));
            $sheet->setCellValueExplicit('R' . $rowNum, (string) ($wali?->phone ?? '-'), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('S' . $rowNum, $st->address ?? '-');

            $sheet->getStyle("A{$rowNum}:S{$rowNum}")->applyFromArray($this->getRowBorder());
            $rowNum++;
        }

        // Enable auto-filter
        $sheet->setAutoFilter('A1:S' . max(1, $rowNum - 1));
        $this->autoSizeColumns($sheet, count($headers));

        $filename = 'Export_Data_Siswa_' . date('Ymd_His') . '.xlsx';
        return $this->streamDownload($spreadsheet, $filename);
    }

    // =========================================================================
    // 2. EXPORT AKUN EXCEL (Siswa + Orang Tua De-duplicated + Petunjuk)
    // =========================================================================
    public function exportAccounts(Collection $students, ?Collection $parents = null): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();

        // ---------------------------------------------------------------------
        // SHEET 1: AKUN SISWA
        // ---------------------------------------------------------------------
        $sheetSiswa = $spreadsheet->getActiveSheet();
        $sheetSiswa->setTitle('Akun Siswa');
        $sheetSiswa->freezePane('A2');

        $headersSiswa = [
            'No',
            'Jenis Akun',
            'Nama Lengkap',
            'NISN (Username)',
            'NIS',
            'Email Portal',
            'Password Awal',
            'Kelas',
            'Jurusan',
            'No. HP',
            'Status Akun',
        ];

        foreach ($headersSiswa as $colIdx => $header) {
            $sheetSiswa->setCellValue(Coordinate::stringFromColumnIndex($colIdx + 1) . '1', $header);
        }
        $sheetSiswa->getStyle('A1:K1')->applyFromArray($this->getHeaderStyle('2563EB')); // Blue theme
        $sheetSiswa->getRowDimension(1)->setRowHeight(28);

        $rowNum = 2;
        foreach ($students as $index => $st) {
            $user = $st->user;
            $hasAccount = (bool) $user;
            $username = $user?->username ?? $st->nisn ?? $st->nis;

            $sheetSiswa->setCellValue('A' . $rowNum, $index + 1);
            $sheetSiswa->setCellValue('B' . $rowNum, 'Siswa');
            $sheetSiswa->setCellValue('C' . $rowNum, $st->full_name);
            $sheetSiswa->setCellValueExplicit('D' . $rowNum, (string) $username, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheetSiswa->setCellValueExplicit('E' . $rowNum, (string) $st->nis, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheetSiswa->setCellValue('F' . $rowNum, $user?->email ?? '-');
            $sheetSiswa->setCellValue('G' . $rowNum, $hasAccount ? 'Sesuai Pendaftaran (Tersimpan Aman)' : 'Belum Dibuatkan');
            $sheetSiswa->setCellValue('H' . $rowNum, $st->schoolClass->name ?? '-');
            $sheetSiswa->setCellValue('I' . $rowNum, $st->schoolClass->major->name ?? '-');
            $sheetSiswa->setCellValueExplicit('J' . $rowNum, (string) ($st->phone ?? '-'), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheetSiswa->setCellValue('K' . $rowNum, $hasAccount ? 'Aktif' : 'Tanpa Akun');

            $sheetSiswa->getStyle("A{$rowNum}:K{$rowNum}")->applyFromArray($this->getRowBorder());
            $rowNum++;
        }
        $sheetSiswa->setAutoFilter('A1:K' . max(1, $rowNum - 1));
        $this->autoSizeColumns($sheetSiswa, count($headersSiswa));

        // ---------------------------------------------------------------------
        // SHEET 2: AKUN ORANG TUA / WALI (De-duplicated)
        // ---------------------------------------------------------------------
        $sheetWali = $spreadsheet->createSheet();
        $sheetWali->setTitle('Akun Orang Tua');
        $sheetWali->freezePane('A2');

        $headersWali = [
            'No',
            'Jenis Akun',
            'Nama Wali Murid',
            'NIK (Username)',
            'Email Portal',
            'Password Awal',
            'Hubungan',
            'Nama Siswa / Anak',
            'Kelas Anak',
            'No. HP Wali',
            'Status Akun',
        ];

        foreach ($headersWali as $colIdx => $header) {
            $sheetWali->setCellValue(Coordinate::stringFromColumnIndex($colIdx + 1) . '1', $header);
        }
        $sheetWali->getStyle('A1:K1')->applyFromArray($this->getHeaderStyle('7C3AED')); // Purple theme
        $sheetWali->getRowDimension(1)->setRowHeight(28);

        // Gather unique parents from students collection or direct parents collection
        $parentProfiles = collect();
        if ($parents && $parents->isNotEmpty()) {
            $parentProfiles = $parents;
        } else {
            // Collect parents linked to the given students
            $parentIds = collect();
            $parentNiks = collect();

            foreach ($students as $st) {
                if ($st->parent_nik) {
                    $parentNiks->push($st->parent_nik);
                }
                foreach ($st->parents as $p) {
                    $parentIds->push($p->id);
                }
            }

            $parentProfiles = ParentProfile::with(['user', 'students.schoolClass'])
                ->where(function ($q) use ($parentIds, $parentNiks) {
                    $q->whereIn('id', $parentIds->unique())
                      ->orWhereIn('nik', $parentNiks->unique());
                })
                ->get();
        }

        $rowWali = 2;
        foreach ($parentProfiles as $pIdx => $p) {
            $pUser = $p->user;
            $hasAccount = (bool) $pUser;
            $pUsername = $pUser?->username ?? $p->nik ?? '-';

            // Gather children names
            $childrenNames = $p->students->pluck('full_name')->join(', ');
            $childrenClasses = $p->students->map(fn($c) => $c->schoolClass->name ?? '-')->unique()->join(', ');

            $sheetWali->setCellValue('A' . $rowWali, $pIdx + 1);
            $sheetWali->setCellValue('B' . $rowWali, 'Orang Tua / Wali');
            $sheetWali->setCellValue('C' . $rowWali, $p->full_name);
            $sheetWali->setCellValueExplicit('D' . $rowWali, (string) $pUsername, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheetWali->setCellValue('E' . $rowWali, $pUser?->email ?? $p->email ?? '-');
            $sheetWali->setCellValue('F' . $rowWali, $hasAccount ? 'Sesuai Pendaftaran (Tersimpan Aman)' : 'Belum Dibuatkan');
            $sheetWali->setCellValue('G' . $rowWali, ucfirst($p->relationship));
            $sheetWali->setCellValue('H' . $rowWali, $childrenNames ?: '-');
            $sheetWali->setCellValue('I' . $rowWali, $childrenClasses ?: '-');
            $sheetWali->setCellValueExplicit('J' . $rowWali, (string) ($p->phone ?? '-'), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheetWali->setCellValue('K' . $rowWali, $hasAccount ? 'Aktif' : 'Tanpa Akun');

            $sheetWali->getStyle("A{$rowWali}:K{$rowWali}")->applyFromArray($this->getRowBorder());
            $rowWali++;
        }
        $sheetWali->setAutoFilter('A1:K' . max(1, $rowWali - 1));
        $this->autoSizeColumns($sheetWali, count($headersWali));

        // ---------------------------------------------------------------------
        // SHEET 3: PETUNJUK & PANDUAN PENGGUNAAN AKUN
        // ---------------------------------------------------------------------
        $sheetPetunjuk = $spreadsheet->createSheet();
        $sheetPetunjuk->setTitle('Petunjuk Akun');

        $sheetPetunjuk->setCellValue('A1', 'PANDUAN & KEBIJAKAN DISTRIBUSI AKUN PORTAL SEKOLAH');
        $sheetPetunjuk->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $instructions = [
            '1. Dokumen ini memuat data akun resmi untuk akses Portal Presensi Sekolah bagi Siswa dan Orang Tua / Wali.',
            '2. Username Siswa menggunakan NISN (atau NIS jika NISN belum tercatat). Siswa juga dapat login menggunakan alamat Email terdaftar.',
            '3. Username Orang Tua / Wali menggunakan NIK (Nomor Induk Kependudukan KTP). Satu akun wali mencakup seluruh anak yang terdaftar.',
            '4. Demi standar keamanan siber, kata sandi telah di-hash secara aman menggunakan algoritma bcrypt di server.',
            '5. Jika pengguna lupa kata sandi atau kata sandi awal tidak diketahui, admin sekolah dapat melakukan reset password melalui panel admin.',
            '6. NISN dan NIK diformat secara khusus sebagai TEKS agar angka 0 (nol) di depan tidak hilang saat dibuka di spreadsheet.',
            '7. Jaga kerahasiaan dokumen ini dan distribusikan informasi akun hanya kepada pihak yang berhak.',
        ];

        $pRow = 3;
        foreach ($instructions as $inst) {
            $sheetPetunjuk->setCellValue('A' . $pRow, $inst);
            $pRow += 2;
        }
        $sheetPetunjuk->getColumnDimension('A')->setWidth(110);

        // Reset active sheet to sheet 1
        $spreadsheet->setActiveSheetIndex(0);

        $filename = 'Export_Akun_Pengguna_' . date('Ymd_His') . '.xlsx';
        return $this->streamDownload($spreadsheet, $filename);
    }

    // =========================================================================
    // 3. EXPORT DATA PENGAJUAN (Submissions)
    // =========================================================================
    public function exportSubmissions(Collection $submissions): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Pengajuan');
        $sheet->freezePane('A2');

        $headers = [
            'No',
            'Kode Pengajuan',
            'Status',
            'Sumber',
            'Tanggal Diajukan',
            'Nama Lengkap Siswa',
            'NISN',
            'NIS',
            'Gender',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Kelas Pilihan',
            'Jurusan',
            'No. HP Siswa',
            'Email Siswa',
            'NIK Wali',
            'Nama Wali Murid',
            'Hubungan',
            'No. HP Wali',
            'Email Wali',
            'Alamat',
            'Catatan Penolakan / Review',
        ];

        foreach ($headers as $colIdx => $header) {
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIdx + 1) . '1', $header);
        }
        $sheet->getStyle('A1:V1')->applyFromArray($this->getHeaderStyle('0D9488')); // Teal theme
        $sheet->getRowDimension(1)->setRowHeight(28);

        $rowNum = 2;
        foreach ($submissions as $idx => $sub) {
            $sheet->setCellValue('A' . $rowNum, $idx + 1);
            $sheet->setCellValue('B' . $rowNum, $sub->submission_code);
            $sheet->setCellValue('C' . $rowNum, $sub->status_label);
            $sheet->setCellValue('D' . $rowNum, ucfirst(str_replace('_', ' ', $sub->source)));
            $sheet->setCellValue('E' . $rowNum, $sub->created_at->format('Y-m-d H:i'));
            $sheet->setCellValue('F' . $rowNum, $sub->full_name);
            $sheet->setCellValueExplicit('G' . $rowNum, (string) ($sub->nisn ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('H' . $rowNum, (string) ($sub->nis ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('I' . $rowNum, $sub->gender === 'L' ? 'L' : 'P');
            $sheet->setCellValue('J' . $rowNum, $sub->birth_place ?? '-');
            $sheet->setCellValue('K' . $rowNum, $sub->birth_date ? $sub->birth_date->format('Y-m-d') : '-');
            $sheet->setCellValue('L' . $rowNum, $sub->schoolClass->name ?? '-');
            $sheet->setCellValue('M' . $rowNum, $sub->schoolClass->major->name ?? '-');
            $sheet->setCellValueExplicit('N' . $rowNum, (string) ($sub->phone ?? '-'), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('O' . $rowNum, $sub->student_email ?? '-');
            $sheet->setCellValueExplicit('P' . $rowNum, (string) ($sub->parent_nik ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('Q' . $rowNum, $sub->parent_name ?? '-');
            $sheet->setCellValue('R' . $rowNum, ucfirst($sub->parent_relationship ?? '-'));
            $sheet->setCellValueExplicit('S' . $rowNum, (string) ($sub->parent_phone ?? '-'), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('T' . $rowNum, $sub->parent_email ?? '-');
            $sheet->setCellValue('U' . $rowNum, $sub->address ?? '-');
            $sheet->setCellValue('V' . $rowNum, $sub->rejection_note ?? '-');

            $sheet->getStyle("A{$rowNum}:V{$rowNum}")->applyFromArray($this->getRowBorder());
            $rowNum++;
        }

        $sheet->setAutoFilter('A1:V' . max(1, $rowNum - 1));
        $this->autoSizeColumns($sheet, count($headers));

        $filename = 'Export_Data_Pengajuan_' . date('Ymd_His') . '.xlsx';
        return $this->streamDownload($spreadsheet, $filename);
    }

    // =========================================================================
    // 4. TEMPLATE EXCEL (Multi-sheet: Import Data, Petunjuk, Data Dictionary, Alur)
    // =========================================================================
    public function generateTemplateXlsx(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();

        // ---------------------------------------------------------------------
        // SHEET 1: IMPORT DATA
        // ---------------------------------------------------------------------
        $sheetImport = $spreadsheet->getActiveSheet();
        $sheetImport->setTitle('Import Data');

        // Row 1: Title Note
        $sheetImport->setCellValue('A1', 'TEMPLATE IMPORT AKUN & DATA SISWA / ORANG TUA');
        $sheetImport->getStyle('A1')->getFont()->setBold(true)->setSize(12);

        $sheetImport->setCellValue('A2', 'Kolom bertanda (*) wajib diisi. Jangan mengubah nama/header kolom.');
        $sheetImport->getStyle('A2')->getFont()->setItalic(true)->setSize(9);

        $sheetImport->setCellValue('A3', 'Password adalah password awal. Sistem menyimpannya dengan hashing aman (bukan plaintext).');
        $sheetImport->getStyle('A3')->getFont()->setItalic(true)->setSize(9);

        // Row 5: Column Headers
        $headers = [
            'No',
            'Role *',
            'Nama Lengkap *',
            'Username *',
            'Email *',
            'Password *',
            'NISN',
            'NIS',
            'Kelas',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'NIK Orang Tua',
            'Nama Orang Tua',
            'Email Orang Tua',
            'No. HP Orang Tua',
            'Alamat',
        ];

        foreach ($headers as $colIdx => $header) {
            $sheetImport->setCellValue(Coordinate::stringFromColumnIndex($colIdx + 1) . '5', $header);
        }
        $sheetImport->getStyle('A5:Q5')->applyFromArray($this->getHeaderStyle('1E293B'));
        $sheetImport->getRowDimension(5)->setRowHeight(26);

        // Sample Data Rows (as requested in existing template)
        $samples = [
            [1, 'siswa', 'Budi Santoso', '0012345678', 'budi@example.com', 'PasswordAwal123!', '0012345678', '2026001', 'XII RPL 1', 'L', 'Medan', '2009-01-15', '1271010000000001', 'Yuli Santoso', 'yuli@example.com', '081234567890', 'Medan'],
            [2, 'siswa', 'Siti Santoso', '0012345679', 'siti@example.com', 'PasswordAwal123!', '0012345679', '2026002', 'XII RPL 1', 'P', 'Medan', '2009-03-20', '1271010000000001', 'Yuli Santoso', 'yuli@example.com', '081234567890', 'Medan'],
            [3, 'ortu', 'Yuli Santoso', '1271010000000001', 'yuli@example.com', 'PasswordOrtu123!', '', '', '', 'P', '', '', '1271010000000001', '', '', '081234567890', 'Medan'],
        ];

        $rIdx = 6;
        foreach ($samples as $row) {
            $sheetImport->setCellValue('A' . $rIdx, $row[0]);
            $sheetImport->setCellValue('B' . $rIdx, $row[1]);
            $sheetImport->setCellValue('C' . $rIdx, $row[2]);
            $sheetImport->setCellValueExplicit('D' . $rIdx, (string) $row[3], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheetImport->setCellValue('E' . $rIdx, $row[4]);
            $sheetImport->setCellValue('F' . $rIdx, $row[5]);
            $sheetImport->setCellValueExplicit('G' . $rIdx, (string) $row[6], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheetImport->setCellValueExplicit('H' . $rIdx, (string) $row[7], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheetImport->setCellValue('I' . $rIdx, $row[8]);
            $sheetImport->setCellValue('J' . $rIdx, $row[9]);
            $sheetImport->setCellValue('K' . $rIdx, $row[10]);
            $sheetImport->setCellValue('L' . $rIdx, $row[11]);
            $sheetImport->setCellValueExplicit('M' . $rIdx, (string) $row[12], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheetImport->setCellValue('N' . $rIdx, $row[13]);
            $sheetImport->setCellValue('O' . $rIdx, $row[14]);
            $sheetImport->setCellValueExplicit('P' . $rIdx, (string) $row[15], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheetImport->setCellValue('Q' . $rIdx, $row[16]);

            $sheetImport->getStyle("A{$rIdx}:Q{$rIdx}")->applyFromArray($this->getRowBorder());
            $rIdx++;
        }

        $this->autoSizeColumns($sheetImport, count($headers));

        // ---------------------------------------------------------------------
        // SHEET 2: PETUNJUK
        // ---------------------------------------------------------------------
        $sheetPetunjuk = $spreadsheet->createSheet();
        $sheetPetunjuk->setTitle('Petunjuk');

        $sheetPetunjuk->setCellValue('A1', 'PETUNJUK IMPORT AKUN & DATA');
        $sheetPetunjuk->getStyle('A1')->getFont()->setBold(true)->setSize(12);

        $petunjukLines = [
            [1, 'Gunakan sheet "Import Data" sebagai data yang diunggah.'],
            [2, 'Role yang disiapkan: siswa dan ortu. Akun admin sebaiknya dibuat melalui panel admin.'],
            [3, 'Username, email, dan NISN harus divalidasi unik sesuai aturan aplikasi.'],
            [4, 'Password adalah password awal dan wajib di-hash di server.'],
            [5, 'Untuk satu orang tua dengan beberapa siswa, gunakan identifier NIK atau Email orang tua yang sama pada baris siswa.'],
            [6, 'Hapus 3 baris contoh sebelum import data sebenarnya.'],
            [7, 'Format tanggal lahir gunakan YYYY-MM-DD, contoh 2009-01-15.'],
            [8, 'Pendaftaran wajah tidak melalui Excel; tetap dilakukan melalui kamera aplikasi.'],
            [9, 'Importer memiliki alur preview, validasi, penampungan pengajuan, dan laporan error per baris.'],
        ];

        $sheetPetunjuk->setCellValue('A3', 'No');
        $sheetPetunjuk->setCellValue('B3', 'Petunjuk Operasional');
        $sheetPetunjuk->getStyle('A3:B3')->applyFromArray($this->getHeaderStyle('334155'));

        foreach ($petunjukLines as $idx => $p) {
            $r = $idx + 4;
            $sheetPetunjuk->setCellValue('A' . $r, $p[0]);
            $sheetPetunjuk->setCellValue('B' . $r, $p[1]);
            $sheetPetunjuk->getStyle("A{$r}:B{$r}")->applyFromArray($this->getRowBorder());
        }
        $sheetPetunjuk->getColumnDimension('A')->setWidth(8);
        $sheetPetunjuk->getColumnDimension('B')->setWidth(90);

        // ---------------------------------------------------------------------
        // SHEET 3: DATA DICTIONARY
        // ---------------------------------------------------------------------
        $sheetDict = $spreadsheet->createSheet();
        $sheetDict->setTitle('Data Dictionary');

        $sheetDict->setCellValue('A1', 'DATA DICTIONARY / STRUKTUR KOLOM');
        $sheetDict->getStyle('A1')->getFont()->setBold(true)->setSize(12);

        $dictHeaders = ['Kolom', 'Wajib', 'Contoh', 'Kegunaan', 'Catatan'];
        foreach ($dictHeaders as $cIdx => $h) {
            $sheetDict->setCellValue(Coordinate::stringFromColumnIndex($cIdx + 1) . '3', $h);
        }
        $sheetDict->getStyle('A3:E3')->applyFromArray($this->getHeaderStyle('334155'));

        $dictData = [
            ['Role', 'Ya', 'siswa', 'Tipe akun', 'siswa / ortu'],
            ['Nama Lengkap', 'Ya', 'Budi Santoso', 'Nama pengguna', 'Nama sesuai identitas'],
            ['Username', 'Ya', '0012345678', 'Login', 'Unik (Gunakan NISN untuk siswa, NIK untuk wali)'],
            ['Email', 'Ya', 'budi@example.com', 'Login / identitas', 'Valid & unik'],
            ['Password', 'Ya', 'PasswordAwal123!', 'Password awal', 'Hash di server'],
            ['NISN', 'Tidak', '0012345678', 'Identitas nasional siswa', 'Khusus Siswa (Format teks)'],
            ['NIS', 'Tidak', '2026001', 'Nomor induk sekolah', 'Khusus Siswa'],
            ['Kelas', 'Tidak', 'XII RPL 1', 'Penempatan kelas', 'Nama atau kode kelas di sistem'],
            ['Jenis Kelamin', 'Tidak', 'L', 'Identitas', 'L / P'],
            ['Tempat Lahir', 'Tidak', 'Medan', 'Identitas', 'Kota tempat lahir'],
            ['Tanggal Lahir', 'Tidak', '2009-01-15', 'Identitas', 'Format YYYY-MM-DD'],
            ['NIK Orang Tua', 'Tidak', '1271010000000001', 'Kunci de-duplikasi wali', '16 digit NIK KTP wali'],
            ['Nama Orang Tua', 'Tidak', 'Yuli Santoso', 'Relasi wali siswa', 'Nama lengkap wali'],
            ['Email Orang Tua', 'Tidak', 'yuli@example.com', 'Akun/Kontak wali', 'Identifier relasi'],
            ['No. HP Orang Tua', 'Tidak', '081234567890', 'Kontak wali', 'Nomor aktif / WA'],
            ['Alamat', 'Tidak', 'Medan', 'Domisili', 'Alamat lengkap tempat tinggal'],
        ];

        foreach ($dictData as $idx => $d) {
            $r = $idx + 4;
            $sheetDict->setCellValue('A' . $r, $d[0]);
            $sheetDict->setCellValue('B' . $r, $d[1]);
            $sheetDict->setCellValue('C' . $r, $d[2]);
            $sheetDict->setCellValue('D' . $r, $d[3]);
            $sheetDict->setCellValue('E' . $r, $d[4]);
            $sheetDict->getStyle("A{$r}:E{$r}")->applyFromArray($this->getRowBorder());
        }
        $this->autoSizeColumns($sheetDict, 5);

        // ---------------------------------------------------------------------
        // SHEET 4: ALUR IMPORT
        // ---------------------------------------------------------------------
        $sheetAlur = $spreadsheet->createSheet();
        $sheetAlur->setTitle('Alur Import');

        $sheetAlur->setCellValue('A1', 'ALUR IMPORT YANG DISARANKAN');
        $sheetAlur->getStyle('A1')->getFont()->setBold(true)->setSize(12);

        $sheetAlur->setCellValue('A3', 'Tahap');
        $sheetAlur->setCellValue('B3', 'Nama Langkah');
        $sheetAlur->setCellValue('C3', 'Deskripsi Operasional');
        $sheetAlur->getStyle('A3:C3')->applyFromArray($this->getHeaderStyle('334155'));

        $alurData = [
            [1, 'Upload', 'Admin memilih dan mengunggah berkas Excel (.xlsx / .csv).'],
            [2, 'Preview', 'Sistem membaca data dan menampilkan pratinjau data valid & error.'],
            [3, 'Validasi', 'Pemeriksaan keunikan username, email, NISN, kesesuaian rombel kelas, dan NIK wali.'],
            [4, 'Pengajuan / Staging', 'Data masuk ke tabel pengajuan untuk ditinjau oleh tim verifikator.'],
            [5, 'Review & Persetujuan', 'Admin memeriksa dan menyetujui calon data siswa.'],
            [6, 'Eksekusi Resmi', 'Data resmi dibuat beserta akun siswa dan akun wali murid secara transaksional.'],
            [7, 'Export Akun', 'Admin mengekspor kartu akun siswa dan orang tua untuk dibagikan.'],
            [8, 'Face Enrollment', 'Pendaftaran wajah siswa dilakukan secara langsung di kamera aplikasi.'],
        ];

        foreach ($alurData as $idx => $a) {
            $r = $idx + 4;
            $sheetAlur->setCellValue('A' . $r, $a[0]);
            $sheetAlur->setCellValue('B' . $r, $a[1]);
            $sheetAlur->setCellValue('C' . $r, $a[2]);
            $sheetAlur->getStyle("A{$r}:C{$r}")->applyFromArray($this->getRowBorder());
        }
        $sheetAlur->getColumnDimension('A')->setWidth(10);
        $sheetAlur->getColumnDimension('B')->setWidth(25);
        $sheetAlur->getColumnDimension('C')->setWidth(85);

        // Back to Sheet 1
        $spreadsheet->setActiveSheetIndex(0);

        $filename = 'template_import_siswa_ortu.xlsx';
        return $this->streamDownload($spreadsheet, $filename);
    }
}
