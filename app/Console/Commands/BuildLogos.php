<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\DesignSystem\ClientLogos;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('logos:build {--path= : Directory for the logo files}')]
#[Description('Build the static client logos into the public folder')]
class BuildLogos extends Command
{
    public function handle(): int
    {
        $directory = (string) ($this->option('path') ?: public_path('logos'));

        ClientLogos::build($directory);

        foreach (ClientLogos::FILES as $file) {
            $this->info("Built logo → {$directory}/{$file}");
        }

        return self::SUCCESS;
    }
}
