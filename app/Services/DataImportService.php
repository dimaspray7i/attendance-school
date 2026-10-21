<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\ParentProfile;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use ZipArchive;

class DataImportService
{
    /**
     * Standard columns supported in import.
     */
    protected array $headerAliases = [
        'nis'                 => ['nis', 'no_induk', 'nomor_induk', 'nis_siswa'],
        'nisn'                => ['nisn', 'nomor_nisn'],
        'full_name'           => ['full_name', 'nama', 'nama_lengkap', 'nama_siswa', 'student_name'],
        'nickname'            => ['nickname', 'nama_panggilan', 'panggilan'],
        'gender'              => ['gender', 'jenis_kelamin', 'jk', 'sex'],
        'birth_place'         => ['birth_place', 'tempat_lahir', 'kota_lahir'],
        'birth_date'          => ['birth_date', 'tanggal_lahir', 'tgl_lahir', 'tgllahir'],
        'class'               => ['class', 'kelas', 'rombel', 'nama_kelas', 'kode_kelas', 'class_code'],
        'address'             => ['address', 'alamat'],
        'phone'               => ['phone', 'no_hp', 'no_telepon', 'telepon', 'hp_siswa', 'no_hp_siswa'],
        'student_email'       => ['student_email', 'email_siswa', 'email'],
        'student_password'    => ['student_password', 'password_siswa', 'password'],
        'parent_nik'          => ['parent_nik', 'nik_ortu', 'nik_wali', 'nik_orang_tua', 'nik_ayah', 'nik_ibu', 'nik'],
        'parent_name'         => ['parent_name', 'nama_ortu', 'nama_orang_tua', 'nama_wali', 'nama_orang_tua_wali', 'ortu'],
        'parent_relationship' => ['parent_relationship', 'hubungan', 'hubungan_keluarga', 'relasi'],
        'parent_phone'        => ['parent_phone', 'no_hp_ortu', 'hp_ortu', 'telepon_ortu', 'phone_ortu', 'no_hp_orang_tua'],
        'parent_email'        => ['parent_email', 'email_ortu', 'email_orang_tua'],
        'parent_password'     => ['parent_password', 'password_ortu', 'password_orang_tua'],
        'parent_occupation'   => ['parent_occupation', 'pekerjaan_ortu', 'pekerjaan_orang_tua', 'pekerjaan'],
    ];

    /**
     * Parse and preview an uploaded file (CSV or XLSX).
     */
    public function parseAndValidate(UploadedFile|string $file): array
    {
        $filePath = $file instanceof UploadedFile ? $file->getRealPath() : $file;
        $extension = strtolower(pathinfo($file instanceof UploadedFile ? $file->getClientOriginalName() : $file, PATHINFO_EXTENSION));

        if ($extension === 'xlsx') {
            $rawRows = $this->parseXlsx($filePath);
        } else {
            $rawRows = $this->parseCsv($filePath);
        }

        if (empty($rawRows)) {
            return [
                'success'       => false,
                'message'       => 'File tidak memiliki data atau baris kosong.',
                'total_rows'    => 0,
                'valid_count'   => 0,
                'warning_count' => 0,
                'error_count'   => 0,
                'rows'          => [],
            ];
        }

        // Header mapping
        $headers = array_shift($rawRows);
        $headerMap = $this->mapHeaders($headers);

        if (!isset($headerMap['nis']) || !isset($headerMap['full_name']) || !isset($headerMap['class'])) {
            return [
                'success'       => false,
                'message'       => 'Kolom wajib tidak lengkap. Kolom wajib: NIS, Nama Siswa, dan Kelas.',
                'total_rows'    => 0,
                'valid_count'   => 0,
                'warning_count' => 0,
                'error_count'   => 0,
                'rows'          => [],
            ];
        }

        return $this->validateRows($rawRows, $headerMap);
    }

    /**
     * Map raw header array to standard field names.
     */
    protected function mapHeaders(array $headers): array
    {
        $map = [];
        foreach ($headers as $index => $header) {
            $raw = (string) $header;
            // Remove text in parentheses e.g. "(Nama atau Kode)" -> ""
            $withoutParens = preg_replace('/\([^)]*\)/', '', $raw);
            $clean = strtolower(trim($withoutParens));
            // Remove any non-alphanumeric character
            $cleanAlphaNum = preg_replace('/[^a-z0-9]/', '', $clean);

            foreach ($this->headerAliases as $standardKey => $aliases) {
                // If standardKey is already mapped, don't overwrite with less specific match
                if (isset($map[$standardKey])) {
                    continue;
                }
                foreach ($aliases as $alias) {
                    $cleanAlias = preg_replace('/[^a-z0-9]/', '', strtolower($alias));
                    if ($cleanAlphaNum === $cleanAlias) {
                        $map[$standardKey] = $index;
                        break;
                    }
                }
            }
        }
        return $map;
    }

    /**
     * Parse CSV with delimiter autodetection.
     */
    protected function parseCsv(string $filePath): array
    {
        $content = file_get_contents($filePath);
        if ($content === false) {
            return [];
        }

        // Remove BOM
        if (str_starts_with($content, "\xEF\xBB\xBF")) {
            $content = substr($content, 3);
        }

        // Autodetect delimiter (comma, semicolon, tab)
        $firstLine = strtok($content, "\r\n");
        $delimiters = [',', ';', "\t"];
        $detectedDelimiter = ',';
        $maxCount = 0;

        foreach ($delimiters as $delim) {
            $count = substr_count((string) $firstLine, $delim);
            if ($count > $maxCount) {
                $maxCount = $count;
                $detectedDelimiter = $delim;
            }
        }

        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $content);
        rewind($stream);

        $rows = [];
        while (($row = fgetcsv($stream, 0, $detectedDelimiter)) !== false) {
            // Skip empty rows
            if (array_filter($row, fn($cell) => trim((string) $cell) !== '') !== []) {
                $rows[] = array_map('trim', $row);
            }
        }
        fclose($stream);

        return $rows;
    }

    /**
     * Parse XLSX using native PHP ZipArchive and SimpleXML without external packages.
     */
    protected function parseXlsx(string $filePath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            return [];
        }

        // 1. Read shared strings
        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $xml = simplexml_load_string($sharedXml);
            if ($xml !== false) {
                foreach ($xml->si as $val) {
                    if (isset($val->t)) {
                        $sharedStrings[] = (string) $val->t;
                    } elseif (isset($val->r)) {
                        $text = '';
                        foreach ($val->r as $r) {
                            $text .= (string) $r->t;
                        }
                        $sharedStrings[] = $text;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        // 2. Read sheet1
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($sheetXml === false) {
            $zip->close();
            return [];
        }

        $xml = simplexml_load_string($sheetXml);
        $zip->close();

        if ($xml === false || !isset($xml->sheetData)) {
            return [];
        }

        $rows = [];
        foreach ($xml->sheetData->row as $row) {
            $rowData = [];
            foreach ($row->c as $cell) {
                $type = (string) $cell['t'];
                $val = (string) $cell->v;

                if ($type === 's') {
                    $val = $sharedStrings[(int) $val] ?? '';
                } elseif ($type === 'inlineStr' && isset($cell->is->t)) {
                    $val = (string) $cell->is->t;
                }

                $rowData[] = trim($val);
            }

            if (array_filter($rowData, fn($cell) => trim((string) $cell) !== '') !== []) {
                $rows[] = $rowData;
            }
        }

        return $rows;
    }

    /**
     * Validate each row against DB and internal consistency.
     */
    protected function validateRows(array $rawRows, array $headerMap): array
    {
        // Cache active academic year
        $activeYear = AcademicYear::where('is_active', true)->first();

        // Cache classes
        $classes = SchoolClass::all();
        $classLookup = [];
        foreach ($classes as $cls) {
            $classLookup[strtolower(str_replace(' ', '', $cls->code))] = $cls;
            $classLookup[strtolower(str_replace(' ', '', $cls->name))] = $cls;
        }

        // Cache existing NIS and User emails in DB
        $existingNisDb = Student::pluck('nis')->map(fn($v) => strtolower(trim($v)))->flip()->toArray();
        $existingEmailsDb = User::pluck('email')->map(fn($v) => strtolower(trim($v)))->flip()->toArray();

        // Tracking file internal duplicates
        $seenNisInFile = [];
        $seenStudentEmailsInFile = [];

        $validatedRows = [];
        $validCount = 0;
        $warningCount = 0;
        $errorCount = 0;

        foreach ($rawRows as $idx => $row) {
            $rowIndex = $idx + 2; // +1 for 0-index, +1 for header line
            $errors = [];
            $warnings = [];

            // Helper to get mapped value
            $getVal = function ($key) use ($row, $headerMap) {
                if (!isset($headerMap[$key]) || !isset($row[$headerMap[$key]])) {
                    return '';
                }
                return trim((string) $row[$headerMap[$key]]);
            };

            $nis = $getVal('nis');
            $nisn = $getVal('nisn');
            $fullName = $getVal('full_name');
            $nickname = $getVal('nickname');
            $genderRaw = strtolower($getVal('gender'));
            $birthPlace = $getVal('birth_place');
            $birthDateRaw = $getVal('birth_date');
            $classRaw = $getVal('class');
            $address = $getVal('address');
            $phone = $getVal('phone');
            $studentEmail = strtolower($getVal('student_email'));
            $studentPassword = $getVal('student_password');

            $parentNik = $getVal('parent_nik');
            $parentName = $getVal('parent_name');
            $parentRelRaw = strtolower($getVal('parent_relationship'));
            $parentPhone = $getVal('parent_phone');
            $parentEmail = strtolower($getVal('parent_email'));
            $parentPassword = $getVal('parent_password');
            $parentOccupation = $getVal('parent_occupation');

            // 1. Validate NIS
            if (empty($nis)) {
                $errors[] = 'NIS wajib diisi.';
            } else {
                $nisKey = strtolower($nis);
                if (isset($existingNisDb[$nisKey])) {
                    $errors[] = "NIS '{$nis}' sudah terdaftar di database.";
                } elseif (isset($seenNisInFile[$nisKey])) {
                    $errors[] = "NIS '{$nis}' duplikat di baris " . $seenNisInFile[$nisKey] . '.';
                } else {
                    $seenNisInFile[$nisKey] = $rowIndex;
                }
            }

            // 2. Validate Full Name
            if (empty($fullName)) {
                $errors[] = 'Nama siswa wajib diisi.';
            }

            // 3. Validate Gender
            $gender = 'L';
            if (in_array($genderRaw, ['l', 'laki-laki', 'laki', 'pria', 'm', 'male', '1'])) {
                $gender = 'L';
            } elseif (in_array($genderRaw, ['p', 'perempuan', 'wanita', 'f', 'female', '2'])) {
                $gender = 'P';
            } else {
                $warnings[] = "Jenis kelamin '{$genderRaw}' tidak standar, diset default 'L'.";
            }

            // 4. Validate Birth Date
            $birthDate = null;
            if (empty($birthDateRaw)) {
                $birthDate = now()->subYears(16)->format('Y-m-d');
                $warnings[] = 'Tanggal lahir kosong, diset default 16 tahun lalu.';
            } else {
                $birthDate = $this->parseDate($birthDateRaw);
                if (!$birthDate) {
                    $birthDate = now()->subYears(16)->format('Y-m-d');
                    $warnings[] = "Format tanggal lahir '{$birthDateRaw}' tidak valid, diset default.";
                }
            }

            // 5. Validate Class
            $cleanClassKey = strtolower(str_replace(' ', '', $classRaw));
            $matchedClass = $classLookup[$cleanClassKey] ?? null;
            if (!$matchedClass) {
                // Try partial match
                foreach ($classLookup as $key => $candidate) {
                    if (str_contains($cleanClassKey, $key) || str_contains($key, $cleanClassKey)) {
                        $matchedClass = $candidate;
                        $warnings[] = "Kelas '{$classRaw}' dicocokkan otomatis ke '{$candidate->name}'.";
                        break;
                    }
                }
            }

            if (!$matchedClass) {
                $errors[] = "Kelas '{$classRaw}' tidak ditemukan di sistem.";
            }

            // 6. Validate Student Email
            if (empty($studentEmail)) {
                // Auto generate student email: nis@sekolah.sch.id
                $studentEmail = 'siswa.' . preg_replace('/[^a-zA-Z0-9]/', '', $nis) . '@sekolah.id';
                $warnings[] = "Email siswa kosong, digenerate otomatis: {$studentEmail}.";
            }

            if (!filter_var($studentEmail, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Format email siswa '{$studentEmail}' tidak valid.";
            } else {
                if (isset($existingEmailsDb[$studentEmail])) {
                    $errors[] = "Email siswa '{$studentEmail}' sudah terdaftar.";
                } elseif (isset($seenStudentEmailsInFile[$studentEmail])) {
                    $errors[] = "Email siswa '{$studentEmail}' duplikat di file.";
                } else {
                    $seenStudentEmailsInFile[$studentEmail] = $rowIndex;
                }
            }

            // 7. Student Password default
            if (empty($studentPassword)) {
                $studentPassword = 'password123';
            }

            // 8. Validate Parent (if present)
            $hasParent = !empty($parentNik) || !empty($parentName) || !empty($parentEmail) || !empty($parentPhone);
            $parentRelationship = 'wali';
            $parentExistsInDb = false;

            if ($hasParent) {
                if (in_array($parentRelRaw, ['ayah', 'bapak', 'father'])) {
                    $parentRelationship = 'ayah';
                } elseif (in_array($parentRelRaw, ['ibu', 'mama', 'mother'])) {
                    $parentRelationship = 'ibu';
                } else {
                    $parentRelationship = $parentRelRaw ?: 'wali';
                }

                // If NIK provided, check existing parent profile by NIK
                if (!empty($parentNik)) {
                    $existingByNik = ParentProfile::where('nik', $parentNik)->first();
                    if ($existingByNik) {
                        $parentExistsInDb = true;
                        if (empty($parentName)) {
                            $parentName = $existingByNik->full_name;
                        }
                        $warnings[] = "Wali dengan NIK '{$parentNik}' ({$existingByNik->full_name}) sudah terdaftar, siswa akan ditautkan.";
                    }
                }

                if (empty($parentName)) {
                    $parentName = 'Orang Tua dari ' . $fullName;
                }

                if (empty($parentEmail)) {
                    $parentEmail = !empty($parentNik)
                        ? 'wali.' . preg_replace('/[^a-zA-Z0-9]/', '', $parentNik) . '@sekolah.id'
                        : 'ortu.' . preg_replace('/[^a-zA-Z0-9]/', '', $nis) . '@sekolah.id';
                }

                if (!filter_var($parentEmail, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = "Format email orang tua '{$parentEmail}' tidak valid.";
                } else {
                    // Check if parent user already exists in DB
                    $existingUser = User::where('email', $parentEmail)->first();
                    if ($existingUser) {
                        if ($existingUser->isOrangTua()) {
                            $parentExistsInDb = true;
                            $warnings[] = "Akun orang tua '{$parentEmail}' sudah ada, siswa akan ditautkan ke akun ini.";
                        } else {
                            $errors[] = "Email orang tua '{$parentEmail}' sudah digunakan untuk akun non-orang-tua.";
                        }
                    }
                }

                if (empty($parentPhone)) {
                    $parentPhone = '-';
                }

                if (empty($parentPassword)) {
                    $parentPassword = 'password123';
                }
            }

            // Determine status
            $status = 'valid';
            if (!empty($errors)) {
                $status = 'error';
                $errorCount++;
            } elseif (!empty($warnings)) {
                $status = 'warning';
                $warningCount++;
                $validCount++;
            } else {
                $validCount++;
            }

            $validatedRows[] = [
                'row_index'    => $rowIndex,
                'status'       => $status,
                'errors'       => $errors,
                'warnings'     => $warnings,
                'data'         => [
                    'nis'                 => $nis,
                    'nisn'                => $nisn,
                    'full_name'           => $fullName,
                    'nickname'            => $nickname ?: null,
                    'gender'              => $gender,
                    'birth_place'         => $birthPlace ?: null,
                    'birth_date'          => $birthDate,
                    'class_name'          => $matchedClass ? $matchedClass->name : $classRaw,
                    'class_id'            => $matchedClass ? $matchedClass->id : null,
                    'academic_year_id'    => $activeYear ? $activeYear->id : 1,
                    'address'             => $address ?: null,
                    'phone'               => $phone ?: null,
                    'student_email'       => $studentEmail,
                    'student_password'    => $studentPassword,
                    'has_parent'          => $hasParent,
                    'parent_nik'          => $parentNik ?: null,
                    'parent_name'         => $parentName,
                    'parent_relationship' => $parentRelationship,
                    'parent_phone'        => $parentPhone,
                    'parent_email'        => $parentEmail,
                    'parent_password'     => $parentPassword,
                    'parent_occupation'   => $parentOccupation ?: null,
                    'parent_exists_in_db' => $parentExistsInDb,
                ],
            ];
        }

        return [
            'success'       => true,
            'message'       => 'Validasi berkas selesai.',
            'total_rows'    => count($rawRows),
            'valid_count'   => $validCount,
            'warning_count' => $warningCount,
            'error_count'   => $errorCount,
            'rows'          => $validatedRows,
        ];
    }

    /**
     * Parse date string with various common formats or Excel serial number.
     */
    protected function parseDate(string $raw): ?string
    {
        $raw = trim($raw);
        if (empty($raw)) {
            return null;
        }

        // Excel serial date number (e.g., 38000)
        if (is_numeric($raw) && (int) $raw > 1000) {
            // Excel epoch starts 1899-12-30
            $days = (int) $raw;
            return Carbon::createFromDate(1899, 12, 30)->addDays($days)->format('Y-m-d');
        }

        $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d', 'd M Y', 'd F Y', 'Ymd'];
        foreach ($formats as $fmt) {
            try {
                $dt = Carbon::createFromFormat($fmt, $raw);
                if ($dt !== false) {
                    return $dt->format('Y-m-d');
                }
            } catch (\Exception) {
                // Continue checking other formats
            }
        }

        try {
            return Carbon::parse($raw)->format('Y-m-d');
        } catch (\Exception) {
            return null;
        }
    }

    /**
     * Simpan data hasil import ke antrean pengajuan (StudentSubmission) untuk diverifikasi admin.
     */
    public function stageAsSubmissions(array $rows, bool $skipErrors = true, ?int $userId = null): array
    {
        $stagedCount = 0;
        $skipped = 0;

        DB::beginTransaction();
        try {
            foreach ($rows as $item) {
                if ($item['status'] === 'error') {
                    if ($skipErrors) {
                        $skipped++;
                        continue;
                    } else {
                        throw new \RuntimeException("Baris {$item['row_index']} gagal: " . implode(', ', $item['errors']));
                    }
                }

                $d = $item['data'];

                \App\Models\StudentSubmission::create([
                    'source'                   => 'excel_import',
                    'submitter_user_id'        => $userId,
                    'status'                   => 'submitted',
                    'nis'                      => $d['nis'] ?? null,
                    'nisn'                     => $d['nisn'] ?? null,
                    'full_name'                => $d['full_name'],
                    'nickname'                 => $d['nickname'] ?? null,
                    'gender'                   => $d['gender'] ?? 'L',
                    'birth_place'              => $d['birth_place'] ?? null,
                    'birth_date'               => $d['birth_date'] ?? null,
                    'class_id'                 => $d['class_id'] ?? null,
                    'academic_year_id'         => $d['academic_year_id'] ?? null,
                    'address'                  => $d['address'] ?? null,
                    'phone'                    => $d['phone'] ?? null,
                    'student_email'            => $d['student_email'] ?? null,
                    'initial_student_password' => $d['student_password'] ?? null,
                    'parent_nik'               => $d['parent_nik'] ?? null,
                    'parent_name'              => $d['parent_name'] ?? null,
                    'parent_relationship'      => $d['parent_relationship'] ?? 'wali',
                    'parent_phone'             => $d['parent_phone'] ?? null,
                    'parent_email'             => $d['parent_email'] ?? null,
                    'parent_address'           => $d['address'] ?? null,
                    'parent_occupation'        => $d['parent_occupation'] ?? null,
                    'initial_parent_password'  => $d['parent_password'] ?? null,
                ]);

                $stagedCount++;
            }

            DB::commit();

            return [
                'success'           => true,
                'staged_count'      => $stagedCount,
                'skipped_rows'      => $skipped,
                'message'           => "Berhasil memasukkan {$stagedCount} data calon siswa ke daftar pengajuan untuk ditinjau.",
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Gagal memasukkan data ke pengajuan: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Execute transactional import of validated rows.
     */
    public function executeImport(array $rows, bool $skipErrors = true): array
    {
        $importedStudents = 0;
        $importedParents = 0;
        $linkedParents = 0;
        $skipped = 0;

        DB::beginTransaction();

        try {
            // Keep track of created parent profiles in this batch by email to link siblings immediately
            $batchParents = [];

            foreach ($rows as $item) {
                if ($item['status'] === 'error') {
                    if ($skipErrors) {
                        $skipped++;
                        continue;
                    } else {
                        throw new \RuntimeException("Baris {$item['row_index']} gagal: " . implode(', ', $item['errors']));
                    }
                }

                $d = $item['data'];

                // Check again for existing NIS to avoid race condition
                if (Student::where('nis', $d['nis'])->exists()) {
                    $skipped++;
                    continue;
                }

                // 1. Create Student User Account (username = NISN or NIS)
                $studentUser = User::create([
                    'name'     => $d['full_name'],
                    'email'    => $d['student_email'],
                    'username' => $d['nisn'] ?: $d['nis'],
                    'password' => Hash::make($d['student_password']),
                    'role'     => 'siswa',
                ]);

                // 2. Create Student Record
                $student = Student::create([
                    'user_id'          => $studentUser->id,
                    'nis'              => $d['nis'],
                    'nisn'             => $d['nisn'],
                    'full_name'        => $d['full_name'],
                    'nickname'         => $d['nickname'],
                    'gender'           => $d['gender'],
                    'birth_place'      => $d['birth_place'] ?? null,
                    'birth_date'       => $d['birth_date'],
                    'class_id'         => $d['class_id'],
                    'academic_year_id' => $d['academic_year_id'],
                    'address'          => $d['address'],
                    'phone'            => $d['phone'],
                    'status'           => 'active',
                    'parent_nik'       => $d['parent_nik'] ?? null,
                ]);

                $importedStudents++;

                // 3. Process Parent / Wali Murid
                if ($d['has_parent']) {
                    $parentNik = !empty($d['parent_nik']) ? trim($d['parent_nik']) : null;
                    $parentEmail = $d['parent_email'] ?? null;
                    $parentProfile = null;

                    if ($parentNik) {
                        // Check if parent already created in this batch by NIK
                        if (isset($batchParents[$parentNik])) {
                            $parentProfile = $batchParents[$parentNik];
                            $linkedParents++;
                        } else {
                            // Check in database by NIK
                            $parentProfile = ParentProfile::where('nik', $parentNik)->first();
                            if ($parentProfile) {
                                $linkedParents++;
                            } else {
                                // Create new Parent User and Profile with NIK as username
                                $parentUser = null;
                                if (!empty($parentEmail)) {
                                    $parentUser = User::create([
                                        'name'     => $d['parent_name'],
                                        'email'    => $parentEmail,
                                        'username' => $parentNik,
                                        'password' => Hash::make($d['parent_password'] ?? 'password123'),
                                        'role'     => 'orang_tua',
                                    ]);
                                }

                                $parentProfile = ParentProfile::create([
                                    'user_id'      => $parentUser?->id,
                                    'nik'          => $parentNik,
                                    'full_name'    => $d['parent_name'],
                                    'relationship' => $d['parent_relationship'] ?? 'wali',
                                    'phone'        => $d['parent_phone'] ?? null,
                                    'email'        => $parentEmail,
                                    'address'      => $d['address'] ?? null,
                                    'occupation'   => $d['parent_occupation'] ?? null,
                                ]);

                                $importedParents++;
                            }
                            $batchParents[$parentNik] = $parentProfile;
                        }
                    } elseif (!empty($parentEmail)) {
                        // Fallback check by email if no NIK
                        if (isset($batchParents[$parentEmail])) {
                            $parentProfile = $batchParents[$parentEmail];
                            $linkedParents++;
                        } else {
                            $parentUser = User::where('email', $parentEmail)->first();
                            if ($parentUser && $parentUser->isOrangTua()) {
                                $parentProfile = $parentUser->parentProfile;
                                $linkedParents++;
                            } else {
                                $parentUser = User::create([
                                    'name'     => $d['parent_name'],
                                    'email'    => $parentEmail,
                                    'password' => Hash::make($d['parent_password']),
                                    'role'     => 'orang_tua',
                                ]);

                                $parentProfile = ParentProfile::create([
                                    'user_id'      => $parentUser->id,
                                    'full_name'    => $d['parent_name'],
                                    'relationship' => $d['parent_relationship'],
                                    'phone'        => $d['parent_phone'],
                                    'email'        => $parentEmail,
                                    'address'      => $d['address'],
                                    'occupation'   => $d['parent_occupation'],
                                ]);

                                $importedParents++;
                            }
                            $batchParents[$parentEmail] = $parentProfile;
                        }
                    }

                    // Attach student to parent profile safely without duplicate pivot rows
                    if ($parentProfile) {
                        $parentProfile->students()->syncWithoutDetaching([$student->id]);
                    }
                }
            }

            DB::commit();

            return [
                'success'           => true,
                'imported_students' => $importedStudents,
                'imported_parents'  => $importedParents,
                'linked_parents'    => $linkedParents,
                'skipped_rows'      => $skipped,
                'message'           => "Berhasil mengimpor {$importedStudents} siswa dan {$importedParents} akun orang tua.",
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Gagal mengimpor data: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Generate sample CSV template content.
     */
    public function generateCsvTemplate(): string
    {
        $headers = [
            'NIS',
            'NISN',
            'Nama Lengkap',
            'Nama Panggilan',
            'Jenis Kelamin (L/P)',
            'Tempat Lahir',
            'Tanggal Lahir (YYYY-MM-DD)',
            'Kelas (Nama atau Kode)',
            'Alamat',
            'No HP Siswa',
            'Email Siswa',
            'Password Siswa',
            'NIK Orang Tua / Wali',
            'Nama Orang Tua / Wali',
            'Hubungan (ayah/ibu/wali)',
            'No HP Orang Tua',
            'Email Orang Tua',
            'Password Orang Tua',
            'Pekerjaan Orang Tua',
        ];

        $sample1 = [
            '1001',
            '0081234567',
            'Budi Santoso',
            'Budi',
            'L',
            'Jakarta',
            '2009-04-15',
            'X RPL 1',
            'Jl. Merdeka No. 12, Jakarta',
            '081234567890',
            'budi.santoso@siswa.sekolah.id',
            'password123',
            '3201010000000002',
            'Santoso Wibowo',
            'ayah',
            '081298765432',
            'santoso.wibowo@gmail.com',
            'password123',
            'Wiraswasta',
        ];

        $sample2 = [
            '1002',
            '0087654321',
            'Siti Aminah',
            'Siti',
            'P',
            'Bandung',
            '2009-08-22',
            'X RPL 1',
            'Jl. Melati No. 5, Jakarta',
            '081398765432',
            'siti.aminah@siswa.sekolah.id',
            'password123',
            '3201010000000003',
            'Aminah Subekti',
            'ibu',
            '081387654321',
            'aminah.subekti@gmail.com',
            'password123',
            'PNS',
        ];

        $output = fopen('php://memory', 'r+');
        // Add UTF-8 BOM so Excel opens it with proper encoding
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, $headers);
        fputcsv($output, $sample1);
        fputcsv($output, $sample2);
        rewind($output);

        $csv = stream_get_contents($output);
        fclose($output);

        return $csv ?: '';
    }
}
