<?php

use App\Enums\SettingInputsTypes;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $setting = Setting::updateOrCreate(
            ['key' => 'donation_monthly_price'],
            [
                'key' => 'donation_monthly_price',
                'col' => 6,
                'type' => SettingInputsTypes::TEXT->value,
                'section' => 'Main Settings',
                'has_localization' => false,
            ]
        );

        // Set default value if setting doesn't exist
        if (!$setting->wasRecentlyCreated && !$setting->translations()->where('translation_id', 1)->exists()) {
            $setting->translations()->sync([
                1 => ['value' => '50'],
                2 => ['value' => '50']
            ]);
        } elseif ($setting->wasRecentlyCreated) {
            $setting->translations()->sync([
                1 => ['value' => '50'],
                2 => ['value' => '50']
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Setting::where('key', 'donation_monthly_price')->delete();
    }
};
