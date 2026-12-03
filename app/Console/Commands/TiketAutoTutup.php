<?php

namespace App\Console\Commands;

use App\Models\Notifikasi;
use App\Models\Tiket;
use Illuminate\Console\Command;

class TiketAutoTutup extends Command
{
    protected $signature   = 'tiket:auto-tutup';
    protected $description = 'Otomatis tutup tiket yang batas waktu feedbacknya sudah lewat (72 jam sejak selesai)';

    public function handle(): int
    {
        $tikets = Tiket::with('user')
            ->where('status', 'selesai')
            ->whereNotNull('auto_tutup_at')
            ->where('auto_tutup_at', '<=', now())
            ->get();

        if ($tikets->isEmpty()) {
            $this->info('Tidak ada tiket yang perlu ditutup otomatis.');
            return self::SUCCESS;
        }

        foreach ($tikets as $tiket) {
            $tiket->update([
                'status'             => 'ditutup',
                'persentase_progres' => 100,
                'selesai_at'         => null,
                'auto_tutup_at'      => null,
            ]);

            Notifikasi::kirim(
                $tiket->user_id,
                'Tiket Ditutup Otomatis: ' . $tiket->judul,
                'Tiket pengaduanmu ditutup otomatis karena batas waktu feedback (72 jam) telah berakhir.',
                'info',
                route('dashboard')
            );
        }

        $this->info("Berhasil menutup {$tikets->count()} tiket secara otomatis.");
        return self::SUCCESS;
    }
}
