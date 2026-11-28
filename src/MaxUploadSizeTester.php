<?php

namespace Sunnysideup\MaxUploadSizeIncreaser;

use SilverStripe\AssetAdmin\Controller\AssetAdmin;
use SilverStripe\Assets\File;
use SilverStripe\Core\Config\Config;
use SilverStripe\Dev\BuildTask;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;

class MaxUploadSizeTester extends BuildTask
{
    protected static string $commandName = 'max-upload-size-tester';

    protected string $title = 'Check Max File Upload Size';

    protected static string $description = 'Test all the settings required for large uploads.';

    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $output->writeForHtml('<h1>php.ini file in use:</h1>');
        $output->writeln((string) php_ini_loaded_file());

        $output->writeForHtml('<h1>php.ini - upload_max_filesize:</h1>');
        $output->writeln($this->phpFileSizeFormatted(ini_get('upload_max_filesize')));

        $output->writeForHtml('<h1>php.ini - post_max_size</h1>');
        $output->writeln($this->phpFileSizeFormatted(ini_get('post_max_size')));

        $output->writeForHtml('<h1>Assets Settings (' . AssetAdmin::class . '::max_upload_size):</h1>');
        $output->writeln($this->phpFileSizeFormatted(Config::inst()->get(AssetAdmin::class, 'max_upload_size')));

        $output->writeForHtml('<h1>Also see .htaccess file in this module</h1>');

        return Command::SUCCESS;
    }

    protected function phpFileSizeFormatted($mixed): string
    {
        return File::format_size($this->ini2bytes((string) $mixed));
    }

    protected function ini2bytes(string $value): int
    {
        $value = trim($value);

        if ($value === '') {
            return 0;
        }

        $unit = strtolower($value[strlen($value) - 1]);

        if (is_numeric($unit)) {
            return (int) $value;
        }

        $number = (float) substr($value, 0, -1);

        return match ($unit) {
            'k' => (int) ($number * 1024),
            'm' => (int) ($number * 1024 ** 2),
            'g' => (int) ($number * 1024 ** 3),
            't' => (int) ($number * 1024 ** 4),
            default => (int) $value,
        };
    }
}
