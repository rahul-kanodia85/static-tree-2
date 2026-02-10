<?php

namespace App\Filament\Resources\FamilyTreeResource\Pages;

use App\Filament\Resources\FamilyTreeResource;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ImportFamilyTree extends Page implements HasForms
{
    use InteractsWithForms;

    /**
     * @var string
     */
    protected static string $resource = FamilyTreeResource::class;

    /**
     * @var string
     */
    protected static string $view = 'filament.resources.family-tree-resource.pages.import-family-tree';

    /**
     * @var bool
     */
    public bool $isImporting = false;

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return __('aks.import_static_tree');
    }

    /**
     * @var array|null
     */
    public ?array $data = [];

    /**
     * @return void
     */
    public function mount(): void
    {
        $this->form->fill();
    }

    /**
     * @param Form $form
     * @return Form
     */
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('aks.import_family_tree_data'))
                    ->description(__('aks.upload_excel_description'))
                    ->schema([
                        FileUpload::make('excel_file')
                            ->label(__('aks.excel_file'))
                            ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel'])
                            ->required()
                            ->disk('public')
                            ->directory('imports'),
                    ]),
            ])
            ->statePath('data');
    }

    /**
     * @return \Illuminate\Http\RedirectResponse|void
     */
    public function import()
    {
        $this->form->validate();
        $this->isImporting = true;

        $this->dispatch('$refresh'); // <— forces re-render before blocking work begins

        /* @var TemporaryUploadedFile $filePath */
        $filePath = array_first($this->data['excel_file']);
        $treeType = 'static';

        // Copy the uploaded file to the expected location
        $destinationPath = Storage::disk('public')->path('family-tree.xlsx');
        copy($filePath->path(), $destinationPath);

        // Run the import command
        $exitCode = Artisan::call('import:family-data', [
            'tree' => $treeType,
        ]);

        if ($exitCode === 0) {
            Notification::make()
                ->title(__('aks.import_successful'))
                ->success()
                ->send();
            $this->isImporting = false;
            return redirect()->route('filament.admin-panel.resources.family-tree.index');
        } else {
            Notification::make()
                ->title(__('aks.import_failed'))
                ->body(__('aks.import_error_message'))
                ->danger()
                ->send();
        }
    }
}
