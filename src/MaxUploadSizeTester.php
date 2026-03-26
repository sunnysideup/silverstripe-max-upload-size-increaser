<?php

namespace Sunnysideup\MaxUploadSizeIncreaser;

use SilverStripe\AssetAdmin\Controller\AssetAdmin;
use SilverStripe\Assets\File;
use SilverStripe\Core\Config\Config;
use SilverStripe\Dev\BuildTask;

class MaxUploadSizeTester extends BuildTask
{
    protected $title = 'Check Max File Upload Size';

    protected $description = 'Test all the settings required for large uploads.';

    private static $segment = 'max-upload-size-tester';

    public function run($request)
    {
        echo '<h1>php.ini file in use:</h1>';
        echo php_ini_loaded_file();

        echo '<h1>php.ini - upload_max_filesize:</h1>';
        echo $this->phpFileSizeFormatted(ini_get('upload_max_filesize'));

        echo '<h1>php.ini - post_max_size</h1>';
        echo $this->phpFileSizeFormatted(ini_get('post_max_size'));

        echo '<h1>Assets Settings (' . AssetAdmin::class . '::max_upload_size):</h1>';
        echo $this->phpFileSizeFormatted(Config::inst()->get(AssetAdmin::class, 'max_upload_size'));

        echo '<h1>Also see .htaccess file in this module</h1>';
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
