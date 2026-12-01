<?php

namespace App\Providers;

use App\Models\Setting;
use App\Support\FileUploadHelper;
use Illuminate\Foundation\Console\ServeCommand;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Validator as ValidationValidator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureServeTempEnvironment();

        // Share server upload limits with all views
        try {
            View::share('serverUploadLimits', FileUploadHelper::getServerUploadLimits());
        } catch (\Throwable $e) {
            // Ignore if in CLI/testing without full view environment
        }

        // Share active global site theme ('light' | 'dark') across public and settings views
        View::composer([
            'layouts.app',
            'home.*',
            'components.*',
            'menu.*',
            'nucomu.*',
            'public.*',
            'errors.*',
            'admin.settings.*',
        ], function ($view): void {
            $view->with('siteTheme', Setting::getSiteTheme());
        });

        // Custom replacer for 'uploaded' validation rule to provide specific Indonesian error messages
        Validator::replacer('uploaded', function ($message, $attribute, $rule, $parameters, $validator) {
            $value = $validator->getValue($attribute);
            $label = $this->resolveUploadAttributeLabel($attribute, $validator);

            if ($value instanceof UploadedFile) {
                $errorCode = $value->getError();
                $specificMessage = FileUploadHelper::getErrorMessageForCode($errorCode, $label);
                if ($specificMessage) {
                    return $specificMessage;
                }
            } else {
                $errorCode = $this->extractFilesErrorCode($attribute);
                if ($errorCode !== null) {
                    $specificMessage = FileUploadHelper::getErrorMessageForCode($errorCode, $label);
                    if ($specificMessage) {
                        return $specificMessage;
                    }
                }
            }

            $serverLimits = FileUploadHelper::getServerUploadLimits();

            return str_replace(
                [':server_max', ':max_server'],
                $serverLimits['upload_max_filesize_raw'],
                $message
            );
        });

        // Custom replacer for 'required' to detect when a required file upload actually failed due to PHP ini size
        Validator::replacer('required', function ($message, $attribute, $rule, $parameters, $validator) {
            $errorCode = $this->extractFilesErrorCode($attribute);
            if ($errorCode !== null && $errorCode !== UPLOAD_ERR_OK && $errorCode !== UPLOAD_ERR_NO_FILE) {
                $label = $this->resolveUploadAttributeLabel($attribute, $validator);
                $specificMessage = FileUploadHelper::getErrorMessageForCode($errorCode, $label);
                if ($specificMessage) {
                    return $specificMessage;
                }
            }

            return $message;
        });
    }

    /**
     * Preserve Windows/Unix temp environment variables when running `php artisan serve`
     * so PHP's built-in server does not fail file uploads with UPLOAD_ERR_NO_TMP_DIR.
     */
    protected function configureServeTempEnvironment(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        foreach (['TMP', 'TEMP', 'TMPDIR', 'USERPROFILE'] as $envKey) {
            if (! in_array($envKey, ServeCommand::$passthroughVariables, true)) {
                ServeCommand::$passthroughVariables[] = $envKey;
            }
        }

        $fallbackTemp = sys_get_temp_dir();
        foreach (['TMP', 'TEMP'] as $tempKey) {
            if (empty($_ENV[$tempKey])) {
                $resolved = getenv($tempKey);
                $_ENV[$tempKey] = ($resolved !== false && $resolved !== '') ? $resolved : $fallbackTemp;
            }
        }
    }

    /**
     * Resolve a clean, human-readable Indonesian label for an uploaded file attribute.
     */
    protected function resolveUploadAttributeLabel(string $attribute, ValidationValidator $validator): string
    {
        if (! empty($validator->customAttributes[$attribute])) {
            return (string) $validator->customAttributes[$attribute];
        }

        $translationKey = "validation.attributes.{$attribute}";
        if (Lang::has($translationKey)) {
            return (string) trans($translationKey);
        }

        if (preg_match('/^photo_files\.(\d+)$/', $attribute, $matches) === 1) {
            return 'Foto '.((int) $matches[1] + 1);
        }

        if (preg_match('/^slot_(\d+)_file$/', $attribute, $matches) === 1) {
            return 'Media Slot '.(int) $matches[1];
        }

        return match ($attribute) {
            'media_file' => 'File Media',
            'photo_files' => 'Foto',
            default => ucfirst(str_replace(['_', '.'], ' ', $attribute)),
        };
    }

    /**
     * Extract PHP upload error code from $_FILES for both flat and dot-notation attributes.
     */
    protected function extractFilesErrorCode(string $attribute): ?int
    {
        if (isset($_FILES[$attribute]['error']) && is_int($_FILES[$attribute]['error'])) {
            return $_FILES[$attribute]['error'];
        }

        if (str_contains($attribute, '.')) {
            $segments = explode('.', $attribute);
            $root = array_shift($segments);
            if ($root !== null && isset($_FILES[$root]['error'])) {
                $error = data_get($_FILES[$root]['error'], implode('.', $segments));
                if (is_int($error)) {
                    return $error;
                }
            }
        }

        return null;
    }
}
