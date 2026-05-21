<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pesan Kontak Baru</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1f2937;">
    <h2 style="color: #0d6efd;">Pesan Kontak Baru dari {{ $contact['name'] }}</h2>
    <p><strong>Nama:</strong> {{ $contact['name'] }}</p>
    <p><strong>Email:</strong> {{ $contact['email'] }}</p>
    <p><strong>Subjek:</strong> {{ $contact['subject'] }}</p>
    <p><strong>Pesan:</strong></p>
    <div style="padding: 16px; background: #f8fafc; border-radius: 12px;">{!! nl2br(e($contact['message'])) !!}</div>
    <p style="margin-top: 24px; color: #6b7280;">Pesan ini dikirim dari halaman kontak AF TWO Sports.</p>
</body>
</html>
