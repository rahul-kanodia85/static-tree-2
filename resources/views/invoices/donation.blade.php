<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة تبرع - {{ $donation->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 14px;
            color: #333;
            padding: 20px;
            direction: rtl;
        }
        .arabic-text {
            direction: rtl;
            text-align: right;
        }
        h1, h2, h3 {
            direction: rtl;
            text-align: right;
        }
        p, td, th {
            direction: rtl;
            text-align: right;
        }
        .info-label {
            direction: rtl;
            text-align: right;
            unicode-bidi: embed;
        }
        span {
            direction: rtl;
            text-align: right;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border: 1px solid #ddd;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #333;
        }
        .header h1 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #333;
        }
        .header p {
            font-size: 14px;
            color: #666;
        }
        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .info-box {
            flex: 1;
            min-width: 200px;
            margin-bottom: 15px;
        }
        .info-box h3 {
            font-size: 16px;
            margin-bottom: 10px;
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .info-box p {
            margin: 5px 0;
            font-size: 13px;
            line-height: 1.5;
        }
        .info-label {
            font-weight: bold;
            display: inline;
            vertical-align: baseline;
        }
        .donation-details {
            margin-bottom: 30px;
        }
        .donation-details table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .donation-details th,
        .donation-details td {
            padding: 12px;
            text-align: right;
            border-bottom: 1px solid #ddd;
        }
        .donation-details th {
            background-color: #f5f5f5;
            font-weight: bold;
            color: #333;
        }
        .donation-details tr:last-child td {
            border-bottom: none;
        }
        .total-section {
            margin-top: 20px;
            text-align: right;
            direction: rtl;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 16px;
        }
        .total-row.final {
            font-size: 18px;
            font-weight: bold;
            border-top: 2px solid #333;
            padding-top: 15px;
            margin-top: 10px;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        .subscribers-section {
            margin-top: 30px;
        }
        .subscribers-section h3 {
            font-size: 16px;
            margin-bottom: 15px;
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .subscriber-item {
            padding: 10px;
            margin-bottom: 10px;
            background-color: #f9f9f9;
            border-right: 3px solid #333;
        }
        .subscriber-item p {
            margin: 5px 0;
            line-height: 1.5;
        }
        .subscriber-item p strong {
            display: inline;
            vertical-align: baseline;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="header">
            <h1>فاتورة تبرع</h1>
            <p>رقم الفاتورة: #{{ $donation->id }}</p>
            <p>تاريخ الإصدار: {{ $donation->created_at->translatedFormat('d/m/Y') }}</p>
        </div>

        <div class="invoice-info">
            <div class="info-box">
                <h3>معلومات المتبرع</h3>
                @if($donation->member)
                <p>{{ $donation->member->name }} <span class="info-label">الاسم:</span></p>
                <p>{{ $donation->member->phone }} <span class="info-label">الهاتف:</span></p>
                @if($donation->member->branch)
                <p>{{ $donation->member->branch->name }} <span class="info-label">الفرع:</span></p>
                @endif
                @endif
            </div>

            <div class="info-box">
                <h3>معلومات التبرع</h3>
                <p>#{{ $donation->id }} <span class="info-label">رقم التبرع:</span></p>
                <p>{{ $donation->type === 'donation' ? __('aks.donation') : __('aks.subscription') }} <span class="info-label">النوع:</span></p>
                @if($donation->donationType)
                <p>{{ $donation->donationType->name('ar') }} <span class="info-label">نوع التبرع:</span></p>
                @endif
                <p>{{ $donation->created_at->translatedFormat('d/m/Y') }} <span class="info-label">التاريخ:</span></p>
                <p>{{ $donation->created_at->translatedFormat('h:i A') }} <span class="info-label">الوقت:</span></p>
            </div>
        </div>

        <div class="donation-details">
            <h3>تفاصيل التبرع</h3>
            <table>
                <thead>
                    <tr>
                        <th>الوصف</th>
                        <th>الكمية</th>
                        <th>المبلغ</th>
                    </tr>
                </thead>
                <tbody>
                    @if($donation->type === 'donation')
                        @if($donation->number_of_shares)
                        <tr>
                            <td>عدد الأسهم</td>
                            <td>{{ $donation->number_of_shares }}</td>
                            <td>{{ number_format($donation->total_amount, 2) }} {{ __('aks.riyal') }}</td>
                        </tr>
                        @elseif($donation->fixed_amount)
                        <tr>
                            <td>مبلغ ثابت</td>
                            <td>1</td>
                            <td>{{ number_format($donation->fixed_amount, 2) }} {{ __('aks.riyal') }}</td>
                        </tr>
                        @endif
                    @elseif($donation->type === 'subscription')
                        @if($donation->number_of_months)
                        <tr>
                            <td>عدد الأشهر</td>
                            <td>{{ $donation->number_of_months }}</td>
                            <td>{{ number_format($donation->total_amount, 2) }} {{ __('aks.riyal') }}</td>
                        </tr>
                        @endif
                    @endif
                </tbody>
            </table>

            <div class="total-section">
                <div class="total-row final">
                    <span>{{ number_format($donation->total_amount, 2) }} {{ __('aks.riyal') }} <span class="info-label">المجموع الكلي:</span></span>
                </div>
            </div>
        </div>

        @if($donation->type === 'subscription' && $donation->subscribers && $donation->subscribers->isNotEmpty())
        <div class="subscribers-section">
            <h3>المشتركين</h3>
            @foreach($donation->subscribers as $subscriber)
            <div class="subscriber-item">
                <p>{{ $subscriber->name }} <strong>الاسم:</strong></p>
                <p>{{ $subscriber->phone }} <strong>الهاتف:</strong></p>
                @if($subscriber->city)
                <p>{{ $subscriber->city->name }} <strong>المدينة:</strong></p>
                @endif
                @if($subscriber->branch)
                <p>{{ $subscriber->branch->name }} <strong>الفرع:</strong></p>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        @if($donation->notes)
        <div class="donation-details">
            <h3>ملاحظات</h3>
            <p>{{ $donation->notes }}</p>
        </div>
        @endif

        <div class="footer">
            <p>شكراً لكم على تبرعكم الكريم</p>
            <p>هذه الفاتورة تم إنشاؤها تلقائياً بتاريخ {{ $donation->created_at->translatedFormat('d/m/Y h:i A') }}</p>
        </div>
    </div>
</body>
</html>

