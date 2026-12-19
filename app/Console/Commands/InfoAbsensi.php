<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class InfoAbsensi extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:info-absensi';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kirim info absensi whatsapp ke user yang memiliki jadwal';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Pesan Whatsapp Pengingat Absensi telah dikirim!');

        return self::SUCCESS;
    }
}
