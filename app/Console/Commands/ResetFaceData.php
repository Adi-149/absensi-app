<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ResetFaceData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'face:reset {--force : Skip confirmation prompt}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hapus semua data wajah (model trainer, foto wajah) dan reset kolom face_master di database';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (!$this->option('force')) {
            if (!$this->confirm('Ini akan menghapus SEMUA data wajah dan model pengenalan wajah. Lanjutkan?')) {
                $this->info('Dibatalkan.');
                return self::SUCCESS;
            }
        }

        $this->info('Menghapus model wajah...');
        if (Storage::disk('local')->exists('face_models')) {
            Storage::disk('local')->deleteDirectory('face_models');
            $this->line('  ✔ face_models/ dihapus');
        } else {
            $this->line('  - face_models/ sudah kosong');
        }

        $this->info('Menghapus foto wajah...');
        if (Storage::disk('public')->exists('faces')) {
            Storage::disk('public')->deleteDirectory('faces');
            $this->line('  ✔ public/faces/ dihapus');
        } else {
            $this->line('  - public/faces/ sudah kosong');
        }

        $this->info('Mereset kolom face_master di database...');
        $count = User::query()->whereNotNull('face_master')->count();
        User::query()->update(['face_master' => null]);
        $this->line("  ✔ {$count} user direset");

        $this->newLine();
        $this->info('✅ Semua data wajah berhasil dihapus.');
        $this->warn('⚠  Setiap user perlu mendaftar ulang wajah mereka sebelum bisa absen.');

        return self::SUCCESS;
    }
}
