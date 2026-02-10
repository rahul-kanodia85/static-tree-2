<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BankAccountResource\Pages;
use App\Models\BankAccount;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BankAccountResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = BankAccount::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-building-library';

    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'bank_account';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'bank_accounts';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.bank_account');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.bank_accounts');
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make(__('aks.basic_information'))
                ->columns(2)
                ->schema([
                    TextInput::make('name_en')
                        ->label(__('aks.name_en'))
                        ->required()
                        ->maxLength(255),
                    TextInput::make('name_ar')
                        ->label(__('aks.name_ar'))
                        ->required()
                        ->maxLength(255),
                    TextInput::make('account_number')
                        ->label(__('aks.account_number'))
                        ->required()
                        ->maxLength(255),
                    FileUpload::make('icon')
                        ->label(__('aks.icon'))
                        ->image()
                        ->directory('bank_accounts/icons')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    /**
     * @param Table $table
     * @return Table
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('icon')
                    ->label(__('aks.icon'))
                    ->circular(),
                TextColumn::make('name_en')
                    ->label(__('aks.name_en'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name_ar')
                    ->label(__('aks.name_ar'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('account_number')
                    ->label(__('aks.account_number'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('aks.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * @return array
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBankAccounts::route('/'),
            'create' => Pages\CreateBankAccount::route('/create'),
            'edit' => Pages\EditBankAccount::route('/{record}/edit'),
        ];
    }
}
