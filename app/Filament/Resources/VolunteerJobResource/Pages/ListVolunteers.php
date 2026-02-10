<?php

namespace App\Filament\Resources\VolunteerJobResource\Pages;

use App\Filament\Resources\VolunteerJobResource;
use App\Models\Volunteer;
use App\Models\VolunteerJob;
use Filament\Actions;
use Filament\Resources\Pages\Page;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class ListVolunteers extends Page implements HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected static string $resource = VolunteerJobResource::class;

    protected static ?string $slug = 'volunteers';

    protected static string $view = 'filament.resources.volunteer-job-resource.pages.list-volunteers';

    public VolunteerJob $record;

    public function mount(VolunteerJob $record): void
    {
        $this->record = $record;
    }

    public function getTitle(): string
    {
        return __('aks.Volunteers for') . " {$this->record->title}";
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Volunteer::query()->where('volunteer_job_id', $this->record->id)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('aks.name'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label(__('aks.phone'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label(__('aks.email'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('address')
                    ->label(__('aks.address'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('service_description')
                    ->label(__('aks.description'))
                    ->limit(50)
                    ->toggleable(),
                Tables\Columns\IconColumn::make('viewed')
                    ->label(__('aks.viewed'))
                    ->boolean()
                    ->toggleable(),
                Tables\Columns\IconColumn::make('mail_sent')
                    ->label(__('aks.mail_sent'))
                    ->boolean()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('attachments')
                    ->label(__('aks.attachments'))
                    ->getStateUsing(function (Volunteer $record) {
                        return $record->attachments->map(function ($attachment) {
                            return $attachment->attachment;
                        });
                    })
                    ->formatStateUsing(function ($state) {
                        if (empty($state)) {
                            return 'No attachments';
                        }

                        $html = '<ul style="list-style-type: disc; padding-left: 20px;">';
                        foreach (collect($state)->values() as $index => $path) {
                            $url = Storage::url($path);
                            $attachmentNumber = $index + 1;
                            $html .= "<li><a href='{$url}' target='_blank'>attachment{$attachmentNumber}</a></li>";
                        }
                        $html .= '</ul>';

                        return $html;
                    })
                    ->html()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('aks.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('viewed')
                    ->label(__('aks.viewed'))
                    ->query(fn (Builder $query): Builder => $query->where('viewed', true)),
                Tables\Filters\Filter::make('not_viewed')
                    ->label(__('aks.not_viewed'))
                    ->query(fn (Builder $query): Builder => $query->where('viewed', false)),
                Tables\Filters\Filter::make('mail_sent')
                    ->label(__('aks.mail_sent'))
                    ->query(fn (Builder $query): Builder => $query->where('mail_sent', true)),
                Tables\Filters\Filter::make('not_mail_sent')
                    ->label(__('aks.not_mail_sent'))
                    ->query(fn (Builder $query): Builder => $query->where('mail_sent', false)),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('mark_as_viewed')
                    ->label(__('aks.mark_as_viewed'))
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(fn (Volunteer $record) => $record->update(['viewed' => true]))
                    ->visible(fn (Volunteer $record) => !$record->viewed),
                Tables\Actions\Action::make('mark_as_not_viewed')
                    ->label(__('aks.mark_as_not_viewed'))
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->action(fn (Volunteer $record) => $record->update(['viewed' => false]))
                    ->visible(fn (Volunteer $record) => $record->viewed)
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('mark_as_viewed')
                        ->label(__('aks.mark_as_viewed'))
                        ->icon('heroicon-o-check')
                        ->action(fn (array $records) => Volunteer::whereIn('id', $records)->update(['viewed' => true]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('mark_as_not_viewed')
                        ->label(__('aks.mark_as_not_viewed'))
                        ->icon('heroicon-o-x-mark')
                        ->action(fn (array $records) => Volunteer::whereIn('id', $records)->update(['viewed' => false]))
                        ->deselectRecordsAfterCompletion()
                ]),
            ])
            ->emptyStateHeading(__('aks.no_volunteers'));
    }
}
