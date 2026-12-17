<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $replySubject }}</title>
</head>
<body style="margin:0;padding:30px;background:#f5f5f5;font-family:Arial,sans-serif;color:#222;">
    <div style="max-width:600px;margin:auto;background:#ffffff;padding:30px;border-radius:8px;">
        <h2 style="margin-top:0;color:#d71920;">IBEX RAINWEAR</h2>

        <p>Halo {{ $contactName }},</p>

        <p>Terima kasih telah menghubungi IBEX Rainwear.</p>

        <div style="padding:18px;background:#f8f8f8;border-left:4px solid #d71920;margin:20px 0;line-height:1.7;">
            {!! nl2br(e($replyMessage)) !!}
        </div>

        <p>Salam hangat,</p>
        <p><strong>Tim IBEX Rainwear</strong></p>
    </div>
</body>
</html>