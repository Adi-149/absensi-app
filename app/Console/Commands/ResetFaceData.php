<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;

class ResetFaceData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'face:reset
                            {--force : Skip confirmation prompt}
                            {--keep-attendance : Jangan hapus data absensi}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset penuh: hapus model wajah, foto wajah, data absensi, dan cuti agar bisa ujicoba dari awal';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $keepAttendance = $this->option('keep-attendance');

        if (!$this->option('force')) {
            $this->warn('⚠  Peringatan: Perintah ini akan menghapus data berikut secara permanen:');
            $this->line('   • Model pengenalan wajah (trainer.yml)');
            $this->line('   • Semua foto wajah user (storage/faces/)');
            $this->line('   • Kolom face_master semua user');
            if (!$keepAttendance) {
                $this->line('   • Seluruh data absensi');
                $this->line('   • Seluruh data pengajuan cuti');
                $this->line('   • Foto absensi (storage/attendances/)');
            }
            $this->newLine();

            if (!$this->confirm('Lanjutkan reset penuh?')) {
                $this->info('Dibatalkan.');
                return self::SUCCESS;
            }
        }

        $this->newLine();

        // ── 1. Hapus model wajah ──────────────────────────────────────────
        $this->info('🗑  Menghapus model wajah...');
        if (Storage::disk('local')->exists('face_models')) {
            Storage::disk('local')->deleteDirectory('face_models');
            $this->line('   ✔ face_models/ dihapus');
        } else {
            $this->line('   - face_models/ sudah kosong');
        }

        // ── 2. Hapus foto wajah ───────────────────────────────────────────
        $this->info('🗑  Menghapus foto wajah...');
        if (Storage::disk('public')->exists('faces')) {
            Storage::disk('public')->deleteDirectory('faces');
            $this->line('   ✔ public/faces/ dihapus');
        } else {
            $this->line('   - public/faces/ sudah kosong');
        }

        // ── 3. Reset face_master di DB ────────────────────────────────────
        $this->info('🔄 Mereset kolom face_master...');
        $count = User::query()->whereNotNull('face_master')->count();
        User::query()->update(['face_master' => null]);
        $this->line("   ✔ {$count} user direset");

        // ── 4. Hapus absensi & cuti (kecuali --keep-attendance) ───────────
        if (!$keepAttendance) {
            $this->info('🗑  Menghapus data absensi...');
            $attendanceCount = Attendance::count();
            // Hapus foto absensi dari storage
            if (Storage::disk('public')->exists('attendances')) {
                Storage::disk('public')->deleteDirectory('attendances');
                $this->line('   ✔ public/attendances/ dihapus');
            }
            Attendance::truncate();
            $this->line("   ✔ {$attendanceCount} record absensi dihapus");

            $this->info('🗑  Menghapus data pengajuan cuti...');
            $leaveCount = LeaveRequest::count();
            LeaveRequest::truncate();
            $this->line("   ✔ {$leaveCount} record cuti dihapus");

            // Reset leave_quota ke default (12)
            User::query()->update(['leave_quota' => 12]);
            $this->line('   ✔ Kuota cuti semua user direset ke 12');
        }

        $this->newLine();
        $this->info('✅ Reset selesai! Aplikasi siap untuk ujicoba dari awal.');
        $this->warn('⚠  Setiap user perlu mendaftar ulang wajah sebelum bisa absen.');
        $this->newLine();

        return self::SUCCESS;
    }
}
