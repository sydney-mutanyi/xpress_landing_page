<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New demo request</title>
</head>
<body style="margin:0;padding:24px;background:#f4f7fc;font-family:Arial,Helvetica,sans-serif;color:#0b1728;">
    <div style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;padding:32px;border:1px solid #e2ebf6;">
        <p style="margin:0 0 4px;font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:#4f46e5;font-weight:700;">Xpress Networks</p>
        <h1 style="margin:0 0 20px;font-size:22px;line-height:1.3;">New demo request</h1>

        <table style="width:100%;border-collapse:collapse;font-size:14px;line-height:1.6;">
            <tr>
                <td style="padding:8px 0;color:#5b6b82;width:130px;">Name</td>
                <td style="padding:8px 0;font-weight:600;">{{ $demoRequest->name }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#5b6b82;">Company</td>
                <td style="padding:8px 0;font-weight:600;">{{ $demoRequest->company }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#5b6b82;">Email</td>
                <td style="padding:8px 0;"><a href="mailto:{{ $demoRequest->email }}" style="color:#4f46e5;">{{ $demoRequest->email }}</a></td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#5b6b82;">Phone</td>
                <td style="padding:8px 0;">{{ $demoRequest->phone ?: 'Not provided' }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#5b6b82;">Subscribers</td>
                <td style="padding:8px 0;">{{ $demoRequest->subscribers ?: 'Not provided' }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#5b6b82;">Source</td>
                <td style="padding:8px 0;">{{ $demoRequest->source }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#5b6b82;">Received</td>
                <td style="padding:8px 0;">{{ $demoRequest->created_at?->toDayDateTimeString() }}</td>
            </tr>
        </table>

        @if (filled($demoRequest->message))
            <div style="margin-top:20px;padding:16px;background:#f6f9fd;border-radius:8px;font-size:14px;line-height:1.6;">
                <p style="margin:0 0 6px;color:#5b6b82;font-size:12px;letter-spacing:.08em;text-transform:uppercase;">Message</p>
                <p style="margin:0;white-space:pre-line;">{{ $demoRequest->message }}</p>
            </div>
        @endif

        <p style="margin:28px 0 0;font-size:12px;color:#8a99ad;">Reference #{{ $demoRequest->id }} — stored in the demo_requests table.</p>
    </div>
</body>
</html>
