<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    /**
     * Isi data demo: 10 absensi + 10 pengajuan izin/cuti/sakit
     * untuk keperluan tampilan laporan.
     */
    public function run(): void
    {
        $karyawanUsers = User::where('role', 'karyawan')->get();
        $adminUser     = User::where('role', 'admin')->first();

        if ($karyawanUsers->isEmpty()) {
            $this->command->warn('Tidak ada user karyawan. Jalankan DatabaseSeeder terlebih dahulu.');
            return;
        }

        // ── 1. Data Absensi (10 record) ──────────────────────────────────
        $this->command->info('Mengisi data absensi...');

        $attendanceData = [
            // Minggu lalu
            ['days_ago' => 7,  'time_in' => '07:10', 'time_out' => '16:05', 'status' => 'hadir'],
            ['days_ago' => 6,  'time_in' => '07:45', 'time_out' => '16:10', 'status' => 'telat'],
            ['days_ago' => 5,  'time_in' => '07:05', 'time_out' => '16:00', 'status' => 'hadir'],
            ['days_ago' => 4,  'time_in' => '07:00', 'time_out' => '16:00', 'status' => 'hadir'],
            ['days_ago' => 3,  'time_in' => '09:30', 'time_out' => null,    'status' => 'alpha'],
            // Minggu ini
            ['days_ago' => 2,  'time_in' => '07:08', 'time_out' => '16:02', 'status' => 'hadir'],
            ['days_ago' => 1,  'time_in' => '07:55', 'time_out' => '16:00', 'status' => 'telat'],
            ['days_ago' => 0,  'time_in' => '07:02', 'time_out' => null,    'status' => 'hadir'],
            // Data user kedua (jika ada lebih dari 1 karyawan)
            ['days_ago' => 5,  'time_in' => '07:00', 'time_out' => '16:00', 'status' => 'hadir', 'user_index' => 1],
            ['days_ago' => 3,  'time_in' => '07:20', 'time_out' => '16:00', 'status' => 'hadir', 'user_index' => 1],
        ];

        foreach ($attendanceData as $data) {
            $userIndex = $data['user_index'] ?? 0;
            $user = $karyawanUsers->get($userIndex) ?? $karyawanUsers->first();
            $date = Carbon::today()->subDays($data['days_ago'])->toDateString();

            // Hindari duplikat
            if (Attendance::where('user_id', $user->id)->where('attendance_date', $date)->exists()) {
                continue;
            }

            Attendance::create([
                'user_id'         => $user->id,
                'attendance_date' => $date,
                'time_in'         => $data['time_in'] ? Carbon::parse($date . ' ' . $data['time_in']) : null,
                'time_out'        => $data['time_out'] ? Carbon::parse($date . ' ' . $data['time_out']) : null,
                'status'          => $data['status'],
                'image_in'        => null,
                'image_out'       => null,
                'ip_address'      => '127.0.0.1',
            ]);
        }

        $this->command->info('   ✔ ' . Attendance::count() . ' record absensi berhasil diisi');

        // ── 2. Pengajuan Izin / Cuti / Sakit (10 record) ─────────────────
        $this->command->info('Mengisi data pengajuan izin/cuti/sakit...');

        $leaveData = [
            ['user_index' => 0, 'type' => 'sakit',  'days_ago_start' => 20, 'duration' => 2, 'status' => 'approved',
             'reason' => 'Demam tinggi dan tidak bisa masuk kerja.',
             'admin_note' => 'Disetujui. Semoga cepat sembuh.'],

            ['user_index' => 0, 'type' => 'izin',   'days_ago_start' => 14, 'duration' => 1, 'status' => 'approved',
             'reason' => 'Ada keperluan keluarga yang tidak bisa ditunda.',
             'admin_note' => 'Disetujui.'],

            ['user_index' => 0, 'type' => 'cuti',   'days_ago_start' => 5,  'duration' => 3, 'status' => 'pending',
             'reason' => 'Cuti tahunan untuk liburan keluarga.',
             'admin_note' => null],

            ['user_index' => 0, 'type' => 'sakit',  'days_ago_start' => 30, 'duration' => 1, 'status' => 'rejected',
             'reason' => 'Sakit kepala.',
             'admin_note' => 'Harap lampirkan surat dokter untuk pengajuan selanjutnya.'],

            ['user_index' => 0, 'type' => 'izin',   'days_ago_start' => 45, 'duration' => 1, 'status' => 'approved',
             'reason' => 'Mengurus administrasi kependudukan.',
             'admin_note' => 'Disetujui.'],

            ['user_index' => 1, 'type' => 'cuti',   'days_ago_start' => 10, 'duration' => 2, 'status' => 'approved',
             'reason' => 'Menghadiri pernikahan saudara di luar kota.',
             'admin_note' => 'Disetujui.'],

            ['user_index' => 1, 'type' => 'sakit',  'days_ago_start' => 25, 'duration' => 3, 'status' => 'approved',
             'reason' => 'Rawat inap karena tipes.',
             'admin_note' => 'Disetujui, sertakan surat dokter.'],

            ['user_index' => 1, 'type' => 'izin',   'days_ago_start' => 3,  'duration' => 1, 'status' => 'pending',
             'reason' => 'Ada urusan mendadak yang harus diselesaikan.',
             'admin_note' => null],

            ['user_index' => 1, 'type' => 'cuti',   'days_ago_start' => 60, 'duration' => 5, 'status' => 'approved',
             'reason' => 'Cuti panjang tahunan.',
             'admin_note' => 'Disetujui.'],

            ['user_index' => 0, 'type' => 'izin',   'days_ago_start' => 2,  'duration' => 1, 'status' => 'pending',
             'reason' => 'Kontrol kesehatan rutin ke rumah sakit.',
             'admin_note' => null],
        ];

        foreach ($leaveData as $data) {
            $userIndex = $data['user_index'];
            $user = $karyawanUsers->get($userIndex) ?? $karyawanUsers->first();
            $startDate = Carbon::today()->subDays($data['days_ago_start']);
            $endDate   = $startDate->copy()->addDays($data['duration'] - 1);

            LeaveRequest::create([
                'user_id'     => $user->id,
                'type'        => $data['type'],
                'start_date'  => $startDate->toDateString(),
                'end_date'    => $endDate->toDateString(),
                'reason'      => $data['reason'],
                'status'      => $data['status'],
                'admin_note'  => $data['admin_note'],
                'approved_by' => $data['status'] !== 'pending' ? ($adminUser?->id) : null,
                'approved_at' => $data['status'] !== 'pending' ? now() : null,
            ]);
        }

        $this->command->info('   ✔ ' . LeaveRequest::count() . ' record izin/cuti/sakit berhasil diisi');
        $this->command->newLine();
        $this->command->info('✅ Data demo berhasil diisi!');
    }
}
