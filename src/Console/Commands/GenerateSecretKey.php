<?php

namespace Pteroca\PelicanAddon\Console\Commands;

use App\Traits\EnvironmentWriterTrait;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use RuntimeException;

class GenerateSecretKey extends Command
{
    use EnvironmentWriterTrait;

    protected $signature = 'pteroca:generate-secret-key {--force : Replace the existing key without asking}';

    protected $description = 'Generate the secret key for single sign-on from PteroCA';

    public function handle(): int
    {
        if (config('pteroca.sso_secret') !== '' && !$this->option('force') && !$this->confirm('A secret key already exists. Single sign-on stops working until PteroCA gets the new one. Replace it?')) {
            return self::FAILURE;
        }

        $key = Str::random(64);

        try {
            $this->writeToEnvironment(['PTEROCA_SSO_SECRET' => $key]);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->line('Set PTEROCA_SSO_SECRET in the environment of Pelican to a random value of at least 32 characters.');

            return self::FAILURE;
        }

        $this->info(sprintf('Secret key generated successfully: %s', $key));
        $this->info('Copy the key and paste it in the PteroCA Panel settings.');

        return self::SUCCESS;
    }
}
