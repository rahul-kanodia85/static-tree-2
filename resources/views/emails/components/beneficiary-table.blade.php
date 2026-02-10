.
<h4>مرحبًا، {{ $serviceName }}</h4>

<h5>يسعدنا إعلامكم أن بعض المستفيدين مهتمون بخدماتكم،</h5>

<h5>تجدون تفاصيل المستفيدين أدناه:</h5>

<table style="width: 100%; border-collapse: collapse; direction: rtl;">
    <thead>
    <tr>
        <th style="border: 1px solid #ddd; padding: 8px; text-align: right;">الاسم</th>
        <th style="border: 1px solid #ddd; padding: 8px; text-align: right;">الهاتف</th>
        <th style="border: 1px solid #ddd; padding: 8px; text-align: right;">البريد الإلكتروني</th>
        <th style="border: 1px solid #ddd; padding: 8px; text-align: right;">تاريخ الإنشاء</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($beneficiaries as $beneficiary)
        <tr>
            <td data-label="الاسم" style="border: 1px solid #ddd; padding: 8px; text-align: right;">{{ $beneficiary->member->name }}</td>
            <td data-label="الهاتف" style="border: 1px solid #ddd; padding: 8px; text-align: right;">{{ $beneficiary->member->phone }}</td>
            <td data-label="البريد الإلكتروني" style="border: 1px solid #ddd; padding: 8px; text-align: right;">{{ $beneficiary->member->email }}</td>
            <td data-label="تاريخ الإنشاء" style="border: 1px solid #ddd; padding: 8px; text-align: right;">{{ $beneficiary->created_at->format('Y-m-d') }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<style>
    /* Mobile responsive styles */
    @media only screen and (max-width: 600px) {
        table, thead, tbody, th, td, tr {
            display: block;
            width: 100%;
        }
        thead tr {
            display: none; /* Hide table headers on small screens */
        }
        tr {
            margin-bottom: 20px;
            padding-bottom: 20px;
        }
        td {
            display: flex;
            flex-direction: column; /* Stack label and value */
            justify-content: flex-start;
            padding: 10px;
            text-align: right;
            direction: rtl;
        }
        td::before {
            content: attr(data-label);
            font-weight: bold;
            margin-left: 10px;
            text-align: right;
            direction: rtl;
        }
    }
</style>
