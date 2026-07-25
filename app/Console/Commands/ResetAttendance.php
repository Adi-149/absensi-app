<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;

class ResetAttendance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:reset
                            {--force : Skip confirmation prompt}
                            {--with-leave : Hapus data cuti juga}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hapus semua data absensi (dan opsional data cuti) untuk ujicoba ulang';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $withLeave = $this->option('with-leave');

        if (!$this->option('force')) {
            $this->warn('⚠  Peringatan: Perintah ini akan menghapus data berikut secara permanen:');
            $this->line('   • Seluruh data absensi (' . Attendance::count() . ' record)');
            $this->line('   • Foto selfie absensi (storage/attendance/)');
            if ($withLeave) {
                $this->line('   • Seluruh data pengajuan cuti (' . LeaveRequest::count() . ' record)');
                $this->line('   • Kuota cuti semua user (direset ke 12)');
            }
            $this->newLine();

            if (!$this->confirm('Lanjutkan?')) {
                $this->info('Dibatalkan.');
                return self::SUCCESS;
            }
        }

        $this->newLine();

        // ── 1. Hapus foto absensi dari storage ────────────────────────────
        $this->info('🗑  Menghapus foto absensi...');
        if (Storage::disk('public')->exists('attendance')) {
            Storage::disk('public')->deleteDirectory('attendance');
            $this->line('   ✔ public/attendance/ dihapus');
        } else {
            $this->line('   - public/attendance/ sudah kosong');
        }

        // ── 2. Hapus semua record absensi ─────────────────────────────────
        $this->info('🗑  Menghapus data absensi...');
        $count = Attendance::count();
        Attendance::truncate();
        $this->line("   ✔ {$count} record absensi dihapus");

        // ── 3. Hapus cuti jika --with-leave ───────────────────────────────
        if ($withLeave) {
            $this->info('🗑  Menghapus data pengajuan cuti...');
            $leaveCount = LeaveRequest::count();
            LeaveRequest::truncate();
            $this->line("   ✔ {$leaveCount} record cuti dihapus");

            $this->info('🔄 Mereset kuota cuti...');
            User::query()->update(['leave_quota' => 12]);
            $this->line('   ✔ Kuota cuti semua user direset ke 12');
        }

        $this->newLine();
        $this->info('✅ Data absensi berhasil dihapus. Aplikasi siap untuk ujicoba dari awal.');

        return self::SUCCESS;
    }
}
