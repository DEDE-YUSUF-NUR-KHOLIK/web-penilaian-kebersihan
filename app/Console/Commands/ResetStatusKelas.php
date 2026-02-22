<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\Kelas;

class ResetStatusKelas extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = "reset:status-kelas";

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Command description";

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Kelas::query()->update([
            "status" => "Belum Dinilai",
        ]);

        $this->info("Status kelas berhasil direset.");
    }
}
