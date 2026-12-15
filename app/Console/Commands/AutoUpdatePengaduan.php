<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use App\Models\Pengaduan;
use Illuminate\Console\Command;

class AutoUpdatePengaduan extends Command
{
    protected $signature = 'pengaduan:auto-update'; //nama command

    protected $description = 'Auto update pengaduan status from "baru" to "menunggu" after 24 hours'; //deskripsi command

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $count = Pengaduan::autoUpdateStatus();

        if ($count > 0) {
            $this->info("{$count} Pengaduan diupdate ke status menunggu.");
        } else {
            $this->info("Tidak ada pengaduan yang perlu diupdate.");
        }

        return Command::SUCCESS;
    }
}
