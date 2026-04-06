<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use App\Models\CompanyInfo;

class PrewarmCache extends Command
{
    protected $signature = 'cache:prewarm';
    protected $description = 'Pre-warm the application cache';

    public function handle()
    {
        $this->info('Pre-warming company info cache...');
        
        $companyInfo = Cache::remember('company_info', 300, function () {
            return CompanyInfo::select('companyName', 'companyType')->first();
        });
        
        if ($companyInfo) {
            $this->info("Cache pre-warmed successfully. Company: " . $companyInfo->companyName);
        } else {
            $this->warn('Cache pre-warmed but no company info found.');
        }
        
        return 0;
    }
}