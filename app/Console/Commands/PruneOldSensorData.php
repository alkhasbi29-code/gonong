<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('app:prune-old-sensor-data')]
#[Description('Command description')]
class PruneOldSensorData extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $cutoff = now()->subDays((int) env('SENSOR_DATA_RETENTION_DAYS', 30));

        $asapDeleted = DB::table('sensor_asap')->where('waktu_cek', '<', $cutoff)->delete();
        $getaranDeleted = DB::table('sensor_getaran')->where('waktu_cek', '<', $cutoff)->delete();

        $this->info("Menghapus {$asapDeleted} data asap dan {$getaranDeleted} data getaran.");

        return self::SUCCESS;
    }
}
