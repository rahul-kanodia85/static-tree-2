@component('mail::message')
    <div style="direction: rtl; text-align: right; font-family: 'Arial', sans-serif;">
        @component('emails.components.beneficiary-table', [
            'serviceName' => $service->name,
            'beneficiaries' => $service->beneficiaries()->whereIn('id', $beneficiaries_ids)->where('mail_sent', 0)->with('member')->get()
        ])
        @endcomponent

        شكرًا،
    {{ config('app.name') }}
@endcomponent

