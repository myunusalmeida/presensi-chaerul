<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class DemoReset extends Command
{
    protected $signature   = 'demo:reset';
    protected $description = 'Reset database demo ke kondisi awal (migrate:fresh + seed)';

    public function handle(): int
    {
        $this->info('[demo:reset] Mulai reset database demo...');

        Artisan::call('migrate:fresh', [
            '--seed'  => true,
            '--force' => true,
        ]);

        $this->info('[demo:reset] Database berhasil direset ke kondisi awal.');
        Log::info('demo:reset dijalankan — database direset ke kondisi awal.');

        return self::SUCCESS;
    }
}
