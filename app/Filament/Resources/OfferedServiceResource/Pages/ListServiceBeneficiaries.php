<?php

namespace App\Filament\Resources\OfferedServiceResource\Pages;

use App\Filament\Resources\OfferedServiceResource;
use App\Mail\BeneficiariesMail;
use App\Models\Service;
use App\Models\ServiceBeneficiary;
use Filament\Actions;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\Page;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;

class ListServiceBeneficiaries extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string $resource = OfferedServiceResource::class;

    protected static string $view = 'filament.resources.offered-service-resource.pages.list-service-beneficiaries';

    public Service $record;

    public function getTitle(): string
    {
        return __('aks.list_service_beneficiaries');
    }

    /**
     * Send mail to selected beneficiaries
     *
     * @param Service $service
     * @return void
     */
    public function sendMail(Service $service): void
    {
        Mail::to(request('mail'))->send(new BeneficiariesMail($service, request('bulk_ids')));

        $service->beneficiaries()->whereIn('id', request('bulk_ids'))->update(['mail_sent' => 1]);
    }

    public function table(Table $table): Table
    {
        // Check if all beneficiaries have mail_sent = 1
        $allMailSent = ServiceBeneficiary::where('service_id', $this->record->id)
            ->where('mail_sent', 0)
            ->count() === 0;

        return $table
            ->query(
                ServiceBeneficiary::query()
                    ->where('service_id', $this->record->id)
            )
            ->columns([
                TextColumn::make('id')
                    ->label(__('aks.beneficiary_id'))
                    ->sortable(),
                TextColumn::make('service.title')
                    ->label(__('aks.service_name'))
                    ->getStateUsing(fn(ServiceBeneficiary $record): string => $record->service->name ?? '-')
                    ->sortable(),
                TextColumn::make('member.name')
                    ->label(__('aks.member_name'))
                    ->getStateUsing(fn(ServiceBeneficiary $record): string => $record->member->name ?? '-')
                    ->sortable(),
                TextColumn::make('member.phone')
                    ->label(__('aks.member_phone'))
                    ->getStateUsing(fn(ServiceBeneficiary $record): string => $record->member->phone ?? '-')
                    ->sortable(),
                TextColumn::make('member.email')
                    ->label(__('aks.member_email'))
                    ->getStateUsing(fn(ServiceBeneficiary $record): string => $record->member->email ?? '-')
                    ->sortable(),
                TextColumn::make('mail_sent')
                    ->label(__('aks.is_mail_sent'))
                    ->getStateUsing(fn(ServiceBeneficiary $record): string => $record->mail_sent ? __('aks.yes') : __('aks.no'))
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('aks.created_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                DeleteAction::make(),
            ])
            ->bulkActions([
                // Only show the send mail action if not all beneficiaries have mail_sent = 1
                BulkAction::make('sendMail')
                    ->label(__('aks.send_mail'))
                    ->icon('heroicon-o-envelope')
                    ->hidden($allMailSent)
                    ->form([
                        TextInput::make('mail')
                            ->label('Email')
                            ->email()
                            ->required(),
                    ])
                    ->action(function (Collection $records, array $data): void {
                        $bulkIds = collect($records)->pluck('id')->toArray();
                        request()->merge(['bulk_ids' => $bulkIds, 'mail' => $data['mail']]);
                        $this->sendMail($this->record);
                    })
                    ->deselectRecordsAfterCompletion()
            ])
            ->emptyStateHeading(__('aks.no_beneficiaries'));
    }
}
