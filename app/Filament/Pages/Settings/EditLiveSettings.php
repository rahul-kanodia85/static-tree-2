<?php

namespace App\Filament\Pages\Settings;

use App\Enums\LiveStreamingTypes;
use App\Enums\SettingInputsTypes;
use App\Models\Setting;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\DB;

class EditLiveSettings extends Page
{
    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-video-camera';

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Settings';

    /**
     * @var string|null
     */
    protected static ?string $navigationLabel = 'Live Settings';

    /**
     * @var int|null
     */
    protected static ?int $navigationSort = 3;

    /**
     * @var string
     */
    protected static string $view = 'filament.pages.settings.edit-settings';

    /**
     * @var array|null
     */
    public ?array $data = [];

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.settings');
    }

    /**
     * @return string
     */
    public static function getNavigationLabel(): string
    {
        return __('aks.live_settings');
    }

    /**
     * @return string|Htmlable
     */
    public function getTitle(): string|Htmlable
    {
        return __('aks.edit_live_settings');
    }

    /**
     * @return void
     */
    public function mount(): void
    {
        $settings = Setting::where('section', 'Live Settings')->get();
        foreach ($settings as $setting) {
            $this->data[$setting->key] = $setting->value;
        }
    }

    /**
     * @param Form $form
     * @return Form
     */
    public function form(Form $form): Form
    {
        $settings = Setting::where('section', 'Live Settings')->get();
        $schema = [];

        foreach ($settings as $setting) {
            $field = $this->createFormField($setting);
            if ($field) {
                $schema[] = $field;
            }
        }

        return $form->schema([
            Section::make(__('aks.live_settings'))
                ->columns(12)
                ->schema($schema)
        ])->statePath('data');
    }

    /**
     * @param Setting $setting
     * @return Checkbox|FileUpload|Select|Textarea|TextInput|null
     */
    private function createFormField(Setting $setting)
    {
        $field = null;
        $value = $setting->value;

        switch ($setting->type) {
            case SettingInputsTypes::TEXT->value:
                $field = TextInput::make($setting->key)
                    ->label(__(sprintf('aks.%s', $setting->key)))
                    ->default($value);
                break;
            case SettingInputsTypes::TEXTAREA->value:
                $field = Textarea::make($setting->key)
                    ->label(__(sprintf('aks.%s', $setting->key)))
                    ->default($value);
                break;
            case SettingInputsTypes::CHECKBOX->value:
                $field = Checkbox::make($setting->key)
                    ->label(__(sprintf('aks.%s', $setting->key)))
                    ->default($value);
                break;
            case SettingInputsTypes::SELECT->value:
                $options = [];
                if ($setting->predefined_values) {
                    $options = [
                        LiveStreamingTypes::YOUTUBE->value => LiveStreamingTypes::YOUTUBE->toLabel(app()->getLocale()),
                        LiveStreamingTypes::X->value => LiveStreamingTypes::X->toLabel(app()->getLocale()),
                    ];
                }
                $field = Select::make($setting->key)
                    ->label(__(sprintf('aks.%s', $setting->key)))
                    ->options($options)
                    ->default($value);
                break;
            case SettingInputsTypes::FILE->value:
                $field = FileUpload::make($setting->key)
                    ->label(__(sprintf('aks.%s', $setting->key)))
                    ->image()
                    ->default($value);
                break;
        }

        if ($field && $setting->col) {
            $field->columnSpan($setting->col);
        }

        return $field;
    }

    /**
     * @return void
     */
    public function save()
    {
        $data = $this->form->getState();

        DB::beginTransaction();
        try {
            foreach ($data as $key => $value) {
                $setting = Setting::where('key', $key)->first();
                if ($setting) {
                    $setting->translations()->sync([1 => ['value' => $value], 2 => ['value' => $value]]);
                }
            }
            DB::commit();

            Notification::make()
                ->title(__('aks.Settings updated successfully'))
                ->success()
                ->send();
        } catch (\Exception $e) {
            DB::rollBack();
            Notification::make()
                ->title(__('aks.Failed to update settings'))
                ->danger()
                ->send();
        }
    }
}
