<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\OrangTua;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Validators\Failure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class SiswaImport implements
    ToCollection,
    WithHeadingRow,
    WithValidation,
    SkipsOnFailure,
    SkipsEmptyRows
{
    use SkipsFailures;

    public $imported = 0;


    public function collection(Collection $rows)
    {
        // Batas waktu eksekusi 5 menit
        set_time_limit(300);

        // Ambil semua nama kelas sekaligus untuk mengurangi query
        $kelasMap = Kelas::pluck('id', 'nama_kelas');

        DB::transaction(function () use ($rows, $kelasMap) {

            foreach ($rows as $row) {

                $nisn = trim($row['nisn']);
                $nama = trim($row['nama']);

                // 1. Cari ID kelas dari data yang sudah dimuat
                $kelasId = null;

                if (!empty($row['kelas'])) {
                    $namaKelas = trim($row['kelas']);

                    if (!isset($kelasMap[$namaKelas])) {
                        throw new \Exception(
                            'Kelas ' . $namaKelas . ' tidak ditemukan.'
                        );
                    }

                    $kelasId = $kelasMap[$namaKelas];
                }

                // 2. Format tanggal lahir
                $tanggalLahir = $this->formatTanggal(
                    $row['tanggal_lahir'] ?? null
                );

                if (!$tanggalLahir) {
                    throw new \Exception(
                        'Format tanggal lahir tidak valid pada NISN ' . $nisn
                    );
                }

                // 3. Password awal siswa
                $passwordSiswa = Carbon::parse($tanggalLahir)->format('dmY');

                // 4. Buat akun siswa
                $userSiswa = User::create([
                    'nama' => $nama,
                    'email' => !empty($row['email'])
                        ? trim($row['email'])
                        : null,
                    'no_hp' => !empty($row['no_hp'])
                        ? trim($row['no_hp'])
                        : null,
                    'username' => $nisn,
                    'password' => Hash::make($passwordSiswa),
                    'role' => 'siswa',
                ]);

                // 5. Buat profil siswa
                $siswa = Siswa::create([
                    'user_id' => $userSiswa->id,
                    'kelas_id' => $kelasId,
                    'nisn' => $nisn,
                    'tanggal_lahir' => $tanggalLahir,
                    'jenis_kelamin' => $row['jenis_kelamin'],
                    'agama' => $row['agama'],
                ]);

                // 6. Buat akun orang tua
                $userOrangTua = User::create([
                    'nama' => 'Orang Tua ' . $nama,
                    'username' => 'ortu' . $nisn,
                    'email' => null,
                    'no_hp' => null,
                    'role' => 'orang_tua',
                    'password' => Hash::make($nisn),
                ]);

                // 7. Hubungkan akun orang tua dengan siswa
                OrangTua::create([
                    'user_id' => $userOrangTua->id,
                    'siswa_id' => $siswa->id,
                    'hubungan' => 'Wali',
                ]);

                $this->imported++;
            }
        });
    }

    public function rules(): array
    {
        return [
            '*.nisn' => [
                'required',
                'string',
                'max:20',
                'unique:siswa,nisn',
                'unique:users,username',
                function ($attribute, $value, $fail) {
                    if (User::where(
                        'username',
                        'ortu' . trim($value)
                    )->exists()) {
                        $fail('Username akun orang tua sudah digunakan.');
                    }
                },
            ],

            '*.nama' => [
                'required',
                'string',
                'max:255',
            ],

            '*.email' => [
                'nullable',
                'email',
                'unique:users,email',
            ],

            '*.no_hp' => [
                'nullable',
                'string',
                'max:20',
            ],

            '*.kelas' => [
                'nullable',
                'string',
                Rule::exists('kelas', 'nama_kelas'),
            ],

            '*.tanggal_lahir' => [
                'required',
            ],

            '*.jenis_kelamin' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],

            '*.agama' => [
                'required',
                Rule::in([
                    'Islam',
                    'Kristen',
                    'Katolik',
                    'Hindu',
                    'Buddha',
                    'Khonghucu',
                ]),
            ],
        ];
    }

    public function customValidationMessages()
    {
        return [
            '*.nisn.required' => 'NISN wajib diisi.',
            '*.nisn.unique' => 'NISN atau username sudah terdaftar.',
            '*.nama.required' => 'Nama siswa wajib diisi.',
            '*.tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            '*.kelas.exists' => 'Nama kelas tidak ditemukan.',
            '*.jenis_kelamin.in' => 'Jenis kelamin tidak valid.',
            '*.agama.in' => 'Agama tidak valid.',
        ];
    }

    private function formatTanggal($tanggal): ?string
    {
        if (empty($tanggal)) {
            return null;
        }

        try {
            // Jika tanggal berupa angka serial Excel
            if (is_numeric($tanggal)) {
                return ExcelDate::excelToDateTimeObject($tanggal)
                    ->format('Y-m-d');
            }

            // Jika berupa objek tanggal
            if ($tanggal instanceof \DateTimeInterface) {
                return Carbon::instance($tanggal)->format('Y-m-d');
            }

            // Jika berupa teks tanggal
            return Carbon::parse($tanggal)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function import(Request $request)
    {
        set_time_limit(300);

        $request->validate([
            'file' => ['required', 'mimes:xlsx,xls,csv'],
        ]);

        $import = new SiswaImport();

        Excel::import($import, $request->file('file'));

        return redirect()
            ->back()
            ->with(
                'success',
                $import->imported .
                    ' siswa berhasil diimpor beserta akun orang tua.'
            );
    }
}
