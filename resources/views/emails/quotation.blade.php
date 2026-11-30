<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $sourceType }} — CodeBrain</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background-color: #f8fafa; color: #0a0a0a; margin: 0; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 16px; overflow: hidden;">
        <div style="background: #0a0a0a; padding: 20px 24px;">
            <span style="font-size: 20px; font-weight: 900; color: #ffffff;">Code<span style="color: #0d9488;">Brain</span></span>
            <span style="display: inline-block; margin-left: 10px; padding: 3px 10px; border-radius: 999px; background: #facc15; color: #0a0a0a; font-size: 11px; font-weight: 700; text-transform: uppercase;">
                {{ $sourceType }}
            </span>
        </div>

        <div style="padding: 24px;">
            <p style="margin-top: 0; color: #3f4752; font-size: 14px;">
                You received a new <strong>{{ strtolower($sourceType) }}</strong> from the CodeBrain website:
            </p>

            <table style="width: 100%; border-collapse: collapse; font-size: 14px; margin-top: 16px;">
                <tr>
                    <td style="padding: 8px 0; color: #5a6472; width: 140px;"><strong>Full Name:</strong></td>
                    <td style="padding: 8px 0; color: #0a0a0a;">{{ $payload['name'] ?? '—' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #5a6472;"><strong>Email:</strong></td>
                    <td style="padding: 8px 0; color: #0a0a0a;">{{ $payload['email'] ?? '—' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #5a6472;"><strong>Phone:</strong></td>
                    <td style="padding: 8px 0; color: #0a0a0a;">{{ $payload['phone'] ?? '—' }}</td>
                </tr>
                @if (!empty($payload['company']))
                <tr>
                    <td style="padding: 8px 0; color: #5a6472;"><strong>Company:</strong></td>
                    <td style="padding: 8px 0; color: #0a0a0a;">{{ $payload['company'] }}</td>
                </tr>
                @endif
                <tr>
                    <td style="padding: 8px 0; color: #5a6472;"><strong>Service:</strong></td>
                    <td style="padding: 8px 0; color: #0d9488; font-weight: 700;">{{ $payload['service'] ?? '—' }}</td>
                </tr>
                @if (!empty($payload['budget']))
                <tr>
                    <td style="padding: 8px 0; color: #5a6472;"><strong>Budget:</strong></td>
                    <td style="padding: 8px 0; color: #0a0a0a;">{{ $payload['budget'] }}</td>
                </tr>
                @endif
                @if (!empty($payload['timeline']))
                <tr>
                    <td style="padding: 8px 0; color: #5a6472;"><strong>Timeline:</strong></td>
                    <td style="padding: 8px 0; color: #0a0a0a;">{{ $payload['timeline'] }}</td>
                </tr>
                @endif
            </table>

            <div style="margin-top: 20px; padding: 16px; background: #f0fdfa; border: 1px solid #ccfbf1; border-radius: 12px;">
                <p style="margin: 0 0 6px 0; font-size: 12px; font-weight: 700; text-transform: uppercase; color: #0d9488;">
                    Project Details
                </p>
                <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #0a0a0a; white-space: pre-line;">
                    {{ $payload['description'] ?? $payload['details'] ?? '—' }}
                </p>
            </div>
        </div>
    </div>
</body>
</html>

