<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\DesignSystem\Brand;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('brand:build {--path= : Directory for the brand files}')]
#[Description('Build the static Acme brand mark into the resources folder')]
class BuildBrand extends Command
{
    public function handle(): int
    {
        $directory = (string) ($this->option('path') ?: resource_path('brand'));

        Brand::build($directory);

        foreach (Brand::FILES as $file) {
            $this->info("Built brand → {$directory}/{$file}");
        }

        return self::SUCCESS;
    }
}
