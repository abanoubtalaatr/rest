<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تحديث حالة الحجز</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>مرحباً {{ $reservation->customer_name }}</h2>

    <p>تم تحديث حالة حجزك.</p>

    <ul>
        <li><strong>التاريخ:</strong> {{ $reservation->reservation_date->format('Y-m-d') }}</li>
        <li><strong>الوقت:</strong> {{ substr((string) $reservation->reservation_time, 0, 5) }}</li>
        <li><strong>عدد الأفراد:</strong> {{ $reservation->guests_count }}</li>
        <li><strong>الحالة السابقة:</strong> {{ $previousStatus->label() }}</li>
        <li><strong>الحالة الحالية:</strong> {{ $reservation->status->label() }}</li>
    </ul>

    <p>شكراً لاختياركم مطعمنا.</p>
</body>
</html>
