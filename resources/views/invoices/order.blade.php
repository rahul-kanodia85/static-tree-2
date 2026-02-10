<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة طلب - {{ $order->id }}</title>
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
        .info-box p {
            direction: rtl;
            unicode-bidi: embed;
        }
        .info-box p span:not(.info-label) {
            direction: ltr;
            unicode-bidi: embed;
            display: inline-block;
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
        .order-details {
            margin-bottom: 30px;
        }
        .order-details table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .order-details th,
        .order-details td {
            padding: 12px;
            text-align: right;
            border-bottom: 1px solid #ddd;
        }
        .order-details th {
            background-color: #f5f5f5;
            font-weight: bold;
            color: #333;
        }
        .order-details tr:last-child td {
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
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending { background-color: #ffc107; color: #000; }
        .status-preparing { background-color: #17a2b8; color: #fff; }
        .status-out_for_delivery { background-color: #17a2b8; color: #fff; }
        .status-delivering { background-color: #17a2b8; color: #fff; }
        .status-finished { background-color: #28a745; color: #fff; }
        .status-cancelled { background-color: #dc3545; color: #fff; }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="header">
            <h1>فاتورة طلب</h1>
            <p>رقم الفاتورة: #{{ $order->id }}</p>
            <p>تاريخ الإصدار: {{ $order->created_at->translatedFormat('d/m/Y') }}</p>
        </div>

        <div class="invoice-info">
            <div class="info-box">
                <h3>معلومات العميل</h3>
                <p>{{ $order->name }} <span class="info-label">الاسم:</span></p>
                <p>{{ $order->phone }} <span class="info-label">الهاتف:</span></p>
                <p>{{ $order->delivery_address }} <span class="info-label">العنوان:</span></p>
                @if($order->lat && $order->long)
                <p>{{ $order->lat }}, {{ $order->long }} <span class="info-label">الإحداثيات:</span></p>
                @endif
            </div>

            <div class="info-box">
                <h3>معلومات الطلب</h3>
                <p>#{{ $order->id }} <span class="info-label">رقم الطلب:</span></p>
                <p>{{ $order->created_at->translatedFormat('d/m/Y') }} <span class="info-label">التاريخ:</span></p>
                <p>{{ $order->created_at->translatedFormat('h:i A') }} <span class="info-label">الوقت:</span></p>
                <p>
                    <span class="status-badge status-{{ $order->status->value }}">
                        {{ __('aks.order_status.' . $order->status->value) }}
                    </span>
                    <span class="info-label">الحالة:</span>
                </p>
            </div>
        </div>

        <div class="order-details">
            <h3>تفاصيل الطلب</h3>
            <table>
                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>الكمية</th>
                        <th>سعر الوحدة</th>
                        <th>المجموع</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $order->product->name ?? 'غير محدد' }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>{{ number_format($order->product->price ?? 0, 2) }} {{ __('aks.riyal') }}</td>
                        <td>{{ number_format($order->total_amount, 2) }} {{ __('aks.riyal') }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="total-section">
                <div class="total-row">
                    <span>{{ number_format($order->total_amount, 2) }} {{ __('aks.riyal') }} <span class="info-label">المجموع الفرعي:</span></span>
                </div>
                <div class="total-row final">
                    <span>{{ number_format($order->total_amount, 2) }} {{ __('aks.riyal') }} <span class="info-label">المجموع الكلي:</span></span>
                </div>
            </div>
        </div>

        @if($order->notes)
        <div class="order-details">
            <h3>ملاحظات</h3>
            <p>{{ $order->notes }}</p>
        </div>
        @endif

        <div class="footer">
            <p>شكراً لكم على ثقتكم بنا</p>
            <p>هذه الفاتورة تم إنشاؤها تلقائياً بتاريخ {{ $order->created_at->translatedFormat('d/m/Y h:i A') }}</p>
        </div>
    </div>
</body>
</html>

