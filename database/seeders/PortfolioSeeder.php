<?php

namespace Database\Seeders;

use App\Services\PortfolioContent;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(PortfolioContent $content): void
    {
        $content->importDefaults();
    }
}
