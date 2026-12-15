<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $subjectLine }}</title>
</head>
<body style="margin:0;padding:0;background-color:#FAF8F3;font-family:Inter,Arial,sans-serif;color:#242321;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#FAF8F3;padding:28px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background-color:#FFFFFF;border:1px solid #E8E0D5;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="background-color:#242321;padding:20px 28px;border-bottom:3px solid #C99642;">
                            <div style="font-size:18px;font-weight:800;letter-spacing:-0.02em;color:#FAF8F3;">
                                QUICKSTAY <span style="color:#E6B45E;">MINDORO</span>
                            </div>
                            <div style="font-size:11px;letter-spacing:0.08em;text-transform:uppercase;color:#B8AFA4;margin-top:4px;">
                                Boarding House Billing &amp; Rental Management
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 10px 0;font-size:14px;color:#77736B;">Hello {{ $recipientName }},</p>
                            <h1 style="margin:0 0 14px 0;font-size:21px;font-weight:800;line-height:1.25;color:#242321;">{{ $headline }}</h1>
                            <p style="margin:0 0 20px 0;font-size:14px;line-height:1.65;color:#45423E;">{{ $messageBody }}</p>

                            @if(!empty($summaryRows))
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#FAF8F3;border:1px solid #E8E0D5;border-radius:12px;margin-bottom:20px;">
                                    @foreach($summaryRows as $label => $value)
                                        <tr>
                                            <td style="padding:10px 16px;font-size:12px;font-weight:600;color:#77736B;border-bottom:1px solid #E8E0D5;">{{ $label }}</td>
                                            <td align="right" style="padding:10px 16px;font-size:13px;font-weight:700;color:#242321;border-bottom:1px solid #E8E0D5;">{{ $value }}</td>
                                        </tr>
                                    @endforeach
                                </table>
                            @endif

                            @if($paymentInstructions)
                                <div style="background-color:#F3EEE5;border-left:3px solid #C99642;padding:12px 16px;border-radius:8px;margin-bottom:20px;">
                                    <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:0.06em;color:#8D6523;margin-bottom:4px;">Payment Instructions</div>
                                    <div style="font-size:13px;line-height:1.5;color:#242321;">{!! nl2br(e($paymentInstructions)) !!}</div>
                                </div>
                            @endif

                            @if($actionUrl)
                                <p style="margin:24px 0 8px 0;">
                                    <a href="{{ $actionUrl }}" style="display:inline-block;background-color:#C99642;color:#242321;font-weight:700;font-size:14px;text-decoration:none;padding:12px 24px;border-radius:999px;">
                                        {{ $actionLabel }}
                                    </a>
                                </p>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#F3EEE5;padding:16px 28px;border-top:1px solid #E8E0D5;font-size:11px;color:#77736B;">
                            QuickStay Mindoro &bull; Verified Boarding Houses across Oriental &amp; Occidental Mindoro.<br>
                            All dates are stated in Philippine Standard Time (Asia/Manila).
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
