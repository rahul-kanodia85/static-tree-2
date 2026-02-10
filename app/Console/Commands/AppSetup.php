<?php

namespace App\Console\Commands;

use App\Enums\LiveStreamingTypes;
use App\Enums\SettingInputsTypes;
use App\Models\Language;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class AppSetup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:setup {--fresh}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Build CRM also, Seed our database with needed data.';

    /**
     * @var array
     */
    protected array $setupFileContent = [
        'run-migration' => FALSE,
        'generate-languages' => FALSE,
        'run-seeder' => FALSE,
        'generate-super-admin' => FALSE,
        'generate-settings' => FALSE
    ];

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        $this->withErrorHandling(function () {
            $this->freshSetupCheck();
            $this->setSetupFileContent();
            foreach ($this->setupFileContent as $option => $status) {
                $method = Str::camel($option);
                if ($this->validateNotSetupBefore($option) && method_exists($this, $method))
                    $this->{$method}();
            }
            $this->completeSetup();
        });
    }

    /**
     * Handle expected errors
     *
     * @param $callback
     */
    protected function withErrorHandling($callback)
    {
        try {
            $callback();
        } catch (\Exception $exception) {
            $this->error($exception->getMessage());
        }
    }

    /**
     * Run all migrations.
     */
    protected function runMigration()
    {
        //Artisan::call('migrate:fresh');

        $this->updateSetupFile('run-migration');
    }

    /**
     * Run all migrations.
     */
    protected function runSeeder()
    {
        Artisan::call('db:seed');

        $this->updateSetupFile('run-seeder');
    }


    /**
     * Generate super-admin user to manage our CRM.
     */
    protected function generateSuperAdmin()
    {
        // generate super-admin here
    }

    /**
     * Run all default languages.
     */
    protected function generateLanguages()
    {
        $english_language = Language::firstOrCreate(['code' => 'en'], ['code' => 'en', 'required' => 1, 'default' => 1]);
        $arabic_language = Language::firstOrCreate(['code' => 'ar'], ['code' => 'ar', 'required' => 1, 'default' => 1]);

        $english_language->translations()->sync([
            $english_language->id => ['name' => 'English'],
            $arabic_language->id => ['name' => 'الانجليزية']
        ]);

        $arabic_language->translations()->sync([
            $english_language->id => ['name' => 'Arabic'],
            $arabic_language->id => ['name' => 'العربية']
        ]);

        $this->updateSetupFile('generate-languages');
    }

    /**
     * Run all default setting keys.
     */
    protected function generateSettings()
    {
        $settings = [
            [
                "row" => ['key' => 'store_link', 'col' => 6, 'type' => SettingInputsTypes::TEXT, 'section' => 'Store Settings', 'has_localization' => false],
                "row_translations" => [1 => ['value' => ''], 2 => ['value' => '']]
            ],
            [
                "row" => ['key' => 'show_meeting', 'col' => 6, 'type' => SettingInputsTypes::CHECKBOX, 'section' => 'Main Settings', 'has_localization' => false],
                "row_translations" => [1 => ['value' => ''], 2 => ['value' => '']]
            ],
            [
                "row" => ['key' => 'meeting_title', 'col' => 6, 'type' => SettingInputsTypes::TEXT, 'section' => 'Main Settings', 'has_localization' => true],
                "row_translations" => [1 => ['value' => ''], 2 => ['value' => '']]
            ],
            [
                "row" => ['key' => 'meeting_date', 'col' => 6, 'type' => SettingInputsTypes::TEXT, 'section' => 'Main Settings', 'has_localization' => false],
                "row_translations" => [1 => ['value' => ''], 2 => ['value' => '']]
            ],
            [
                "row" => ['key' => 'meeting_link', 'col' => 6, 'type' => SettingInputsTypes::TEXT, 'section' => 'Main Settings', 'has_localization' => false],
                "row_translations" => [1 => ['value' => ''], 2 => ['value' => '']]
            ],
            [
                "row" => ['key' => 'origin', 'col' => 6, 'type' => SettingInputsTypes::TEXTAREA, 'section' => 'Main Settings', 'has_localization' => true],
                "row_translations" => [1 => ['value' => ''], 2 => ['value' => '']]
            ],
            [
                "row" => ['key' => 'about_us', 'col' => 6, 'type' => SettingInputsTypes::TEXTAREA, 'section' => 'Main Settings', 'has_localization' => true],
                "row_translations" => [1 => ['value' => ''], 2 => ['value' => '']]
            ],
            [
                "row" => ['key' => 'contact_email', 'col' => 6, 'type' => SettingInputsTypes::TEXT, 'section' => 'Main Settings', 'has_localization' => false],
                "row_translations" => [1 => ['value' => ''], 2 => ['value' => '']]
            ],
            [
                "row" => ['key' => 'contact_phone', 'col' => 6, 'type' => SettingInputsTypes::TEXT, 'section' => 'Main Settings', 'has_localization' => false],
                "row_translations" => [1 => ['value' => ''], 2 => ['value' => '']]
            ],
            [
                "row" => ['key' => 'whatsapp_phone', 'col' => 6, 'type' => SettingInputsTypes::TEXT, 'section' => 'Main Settings', 'has_localization' => false],
                "row_translations" => [1 => ['value' => ''], 2 => ['value' => '']]
            ],
            [
                "row" => ['key' => 'live_streaming', 'col' => 6, 'type' => SettingInputsTypes::TEXT, 'section' => 'Live Settings', 'has_localization' => false],
                "row_translations" => [1 => ['value' => ''], 2 => ['value' => '']]
            ],
            [
                "row" => ['key' => 'family_logo', 'col' => 6, 'type' => SettingInputsTypes::FILE, 'section' => 'Shajara Images', 'has_localization' => false],
                "row_translations" => [1 => ['value' => ''], 2 => ['value' => '']]
            ],
            [
                "row" => ['key' => 'live_streaming_type', 'predefined_values' => json_encode(LiveStreamingTypes::list()), 'col' => 6, 'type' => SettingInputsTypes::SELECT, 'section' => 'Live Settings', 'has_localization' => false],
                "row_translations" => [1 => ['value' => ''], 2 => ['value' => '']]
            ],
            //Start tree leaves colors settings
            [
                "row" => ['key' => 'male_color', 'col' => 6, 'type' => SettingInputsTypes::SELECT, 'section' => 'Tree leaves colors', 'has_localization' => false],
                "row_translations" => [1 => ['value' => '50'], 2 => ['value' => '50']]
            ],
            [
                "row" => ['key' => 'female_color', 'col' => 6, 'type' => SettingInputsTypes::SELECT, 'section' => 'Tree leaves colors', 'has_localization' => false],
                "row_translations" => [1 => ['value' => '80'], 2 => ['value' => '80']]
            ],
            [
                "row" => ['key' => 'live_color', 'col' => 6, 'type' => SettingInputsTypes::SELECT, 'section' => 'Tree leaves colors', 'has_localization' => false],
                "row_translations" => [1 => ['value' => '80'], 2 => ['value' => '80']]
            ],
            [
                "row" => ['key' => 'death_color', 'col' => 6, 'type' => SettingInputsTypes::SELECT, 'section' => 'Tree leaves colors', 'has_localization' => false],
                "row_translations" => [1 => ['value' => '80'], 2 => ['value' => '80']]
            ],
            [
                "row" => ['key' => 'wife_color', 'col' => 6, 'type' => SettingInputsTypes::SELECT, 'section' => 'Tree leaves colors', 'has_localization' => false],
                "row_translations" => [1 => ['value' => '80'], 2 => ['value' => '80']]
            ],
            [
                "row" => ['key' => 'son_wife_color', 'col' => 6, 'type' => SettingInputsTypes::SELECT, 'section' => 'Tree leaves colors', 'has_localization' => false],
                "row_translations" => [1 => ['value' => '80'], 2 => ['value' => '80']]
            ],
            [
                "row" => ['key' => 'daughter_husband_color', 'col' => 6, 'type' => SettingInputsTypes::SELECT, 'section' => 'Tree leaves colors', 'has_localization' => false],
                "row_translations" => [1 => ['value' => '80'], 2 => ['value' => '80']]
            ],
            [
                "row" => ['key' => 'tree_search_color', 'col' => 6, 'type' => SettingInputsTypes::SELECT, 'section' => 'Tree leaves colors', 'has_localization' => false],
                "row_translations" => [1 => ['value' => '80'], 2 => ['value' => '80']]
            ],
            [
                "row" => ['key' => 'family_tree', 'col' => 6, 'type' => SettingInputsTypes::FILE, 'section' => 'Shajara Images', 'has_localization' => false],
                "row_translations" => [1 => ['value' => ''], 2 => ['value' => '']]
            ],

        ];

        foreach ($settings as $setting) {
            $added_setting = Setting::updateOrCreate(
                ["key" => $setting["row"]["key"]],
                $setting["row"]
            );
            if (!$added_setting->translations->count())
                $added_setting->translations()->sync($setting["row_translations"]);
        }


        $this->updateSetupFile('generate-settings');
    }

    /**
     * Mark the setup as completed
     */
    protected function completeSetup()
    {
        file_put_contents($this->getSetupFilePath(), json_encode($this->setupFileContent));

        $this->info('Setup is completed');
    }

    /**
     * Get the lock file name
     *
     * @return string
     */
    protected function getSetupFilePath()
    {
        return storage_path('setup.json');
    }

    /**
     * @return void
     */
    private function setSetupFileContent(): void
    {
        $this->setupFileContent = $this->getSetupFileContent();
    }

    /**
     * Prepare setup file content.
     *
     * @return array
     */
    private function getSetupFileContent(): array
    {
        return file_exists($this->getSetupFilePath())
            ? json_decode(file_get_contents($this->getSetupFilePath()), TRUE)
            : $this->setupFileContent;
    }

    /**
     * @return void
     */
    protected function updateSetupFile($option): void
    {
        $this->setupFileContent = Collection::make($this->setupFileContent)
            ->map(fn($value, $key) => $key === $option ?: $value)->toArray();
    }

    /**
     * @return bool
     */
    protected function validateNotSetupBefore($option): bool
    {
        return !Collection::make($this->setupFileContent)
            ->filter(fn($value, $key) => $key === $option)[$option];
    }

    /**
     * @return void
     */
    protected function freshSetupCheck(): void
    {
        if ($this->option('fresh'))
            !file_exists($this->getSetupFilePath()) ?: unlink($this->getSetupFilePath());
    }
}
