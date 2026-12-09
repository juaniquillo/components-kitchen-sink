<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\DesignSystem\SiteMark;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('sink:build {--path= : Directory for the site mark files}')]
#[Description('Build the static kitchen sink mark into the resources folder')]
class BuildSiteMark extends Command
{
    public function handle(): int
    {
        $directory = (string) ($this->option('path') ?: resource_path('site'));

        SiteMark::build($directory);

        foreach (SiteMark::FILES as $file) {
            $this->info("Built site mark → {$directory}/{$file}");
        }

        return self::SUCCESS;
    }
}
