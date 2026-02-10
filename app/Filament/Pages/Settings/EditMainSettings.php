<?php

namespace App\Filament\Pages\Settings;

use App\Enums\SettingInputsTypes;
use App\Models\Setting;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\DB;

class EditMainSettings extends Page
{
    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-cog';

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Settings';

    /**
     * @var string|null
     */
    protected static ?string $navigationLabel = 'Main Settings';

    /**
     * @var int|null
     */
    protected static ?int $navigationSort = 1;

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
        return __('aks.main_settings');
    }

    /**
     * @return string|Htmlable
     */
    public function getTitle(): string|Htmlable
    {
        return __('aks.edit_main_settings');
    }

    /**
     * @return void
     */
    public function mount(): void
    {
        $settings = Setting::where('section', 'Main Settings')->get();
        foreach ($settings as $setting) {
            if ($setting->has_localization) {
                $this->data[$setting->key . '__en'] = $setting->value('en');
                $this->data[$setting->key . '__ar'] = $setting->value('ar');
            } else {
                $this->data[$setting->key . '__en'] = $setting->value;
            }
        }
    }

    /**
     * @param Form $form
     * @return Form
     */
    public function form(Form $form): Form
    {
        $settings = Setting::where('section', 'Main Settings')->get();
        $schema = [];

        foreach ($settings as $setting) {
            $field = $this->createFormField($setting);
            if ($field) {
                $schema[] = $field;
            }
            if ($setting->has_localization) {
                $field = $this->createFormField($setting, 'ar');
                if ($field)
                    $schema[] = $field;
            }
        }

        return $form->schema([
            Section::make(__('aks.main_settings'))
                ->columns(12)
                ->schema($schema)
        ])->statePath('data');
    }

    /**
     * @param Setting $setting
     * @param $language
     * @return DatePicker|FileUpload|RichEditor|Select|TextInput|ToggleButtons|null
     */
    private function createFormField(Setting $setting, $language = 'en')
    {
        $field = null;
        $value = $setting->value;

        switch ($setting->type) {
            case SettingInputsTypes::TEXT->value:
                if ($setting->has_localization) {
                    $field = TextInput::make($setting->key . '__' . $language)
                        ->label(__(sprintf('aks.%s', $setting->key . '_' . $language)))
                        ->default($value);
                } else {
                    $field = TextInput::make($setting->key . '__' . $language)
                        ->label(__(sprintf('aks.%s', $setting->key)))
                        ->default($value);
                }
                break;
            case SettingInputsTypes::TEXTAREA->value:
                if ($setting->has_localization) {
                    $field = RichEditor::make($setting->key . '__' . $language)
                        ->label(__(sprintf('aks.%s', $setting->key . '__' . $language)))
                        ->default($value);
                } else {
                    $field = RichEditor::make($setting->key . '__' . $language)
                        ->label(__(sprintf('aks.%s', $setting->key)))
                        ->default($value);
                }
                break;
            case SettingInputsTypes::CHECKBOX->value:
                $field = ToggleButtons::make($setting->key . '__' . $language)
                    ->label(__(sprintf('aks.%s', $setting->key)))
                    ->boolean()
                    ->inline()
                    ->default($value);
                break;
            case SettingInputsTypes::SELECT->value:
                $options = [];
                if ($setting->predefined_values) {
                    $options = json_decode($setting->predefined_values, true);
                    $options = array_combine($options, $options);
                }
                $field = Select::make($setting->key . '__' . $language)
                    ->label(__(sprintf('aks.%s', $setting->key)))
                    ->options($options)
                    ->default($value);
                break;
            case SettingInputsTypes::FILE->value:
                $field = FileUpload::make($setting->key . '__' . $language)
                    ->label(__(sprintf('aks.%s', $setting->key)))
                    ->image()
                    ->default($value);
                break;
            case SettingInputsTypes::DATE->value:
                $field = DatePicker::make($setting->key . '__' . $language)
                    ->label(__(sprintf('aks.%s', $setting->key)))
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
                $key = explode('__', $key);

                $setting = Setting::where('key', $key[0])->first();
                if ($setting) {
                    $setting->translations()->syncWithoutDetaching(
                        [(last($key) == 'en' ? 1 : 2) => ['value' => $value]]
                    );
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
