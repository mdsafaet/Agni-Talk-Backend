<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>We have received your enquiry — AgniTalk</title>
</head>

<body style="margin:0; padding:0; background-color:#f3f6fa; font-family:Arial,Helvetica,sans-serif; color:#253348;">

    <table
        role="presentation"
        width="100%"
        cellpadding="0"
        cellspacing="0"
        border="0"
        style="background-color:#f3f6fa;"
    >
        <tr>
            <td align="center" style="padding:32px 12px;">

                <table
                    role="presentation"
                    width="100%"
                    cellpadding="0"
                    cellspacing="0"
                    border="0"
                    style="width:100%; max-width:600px; background-color:#ffffff; border:1px solid #e2e8f0; border-radius:12px;"
                >
                    {{-- Logo --}}
                    <tr>
                        <td
                            align="center"
                            style="padding:28px 24px 20px; border-bottom:1px solid #edf1f5;"
                        >
                            @if (is_file(public_path('images/agni-logo.png')))
                                <img
                                    src="{{ $message->embed(public_path('images/agni-logo.png')) }}"
                                    alt="AgniTalk"
                                    width="150"
                                    style="display:block; width:150px; max-width:100%; height:auto; border:0;"
                                >
                            @else
                                <p style="margin:0; font-size:26px; font-weight:bold; color:#003366;">
                                    AgniTalk
                                </p>
                            @endif

                            <p style="margin:10px 0 0; font-size:12px; color:#64748b;">
                                by Agni Systems PLC.
                            </p>
                        </td>
                    </tr>

                    {{-- Message --}}
                    <tr>
                        <td style="padding:28px 24px;">
                            <h1 style="margin:0 0 20px; font-size:24px; line-height:1.4; color:#003366;">
                                We’ve received your enquiry
                            </h1>

                            <p style="margin:0 0 16px; font-size:16px; line-height:1.7;">
                                Hello {{ $customerName }},
                            </p>

                            <p style="margin:0 0 16px; font-size:16px; line-height:1.7;">
                                Thank you for contacting AgniTalk.
                            </p>

                            <p style="margin:0 0 24px; font-size:16px; line-height:1.7;">
                                Your enquiry has been received. Our support team
                                will review your message and get back to you.
                            </p>

                            <table
                                role="presentation"
                                width="100%"
                                cellpadding="0"
                                cellspacing="0"
                                border="0"
                                style="background-color:#f0f6fb; border:1px solid #dce9f3; border-radius:8px;"
                            >
                                <tr>
                                    <td style="padding:16px;">
                                        <p style="margin:0 0 6px; font-size:12px; color:#52667a;">
                                            YOUR ENQUIRY REFERENCE
                                        </p>

                                        <p style="margin:0; font-size:18px; font-weight:bold; color:#003366;">
                                            {{ $reference }}
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:24px 0; font-size:15px; line-height:1.7;">
                                To share more information, reply to this email
                                and include your reference number.
                            </p>

                            <table
                                role="presentation"
                                cellpadding="0"
                                cellspacing="0"
                                border="0"
                            >
                                <tr>
                                    <td
                                        align="center"
                                        bgcolor="#003366"
                                        style="border-radius:6px;"
                                    >
                                        <a
                                            href="https://agnitalk.com"
                                            style="display:inline-block; padding:13px 24px; border:1px solid #003366; border-radius:6px; font-size:15px; font-weight:bold; color:#ffffff; text-decoration:none;"
                                        >
                                            Visit AgniTalk
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:28px 0 0; font-size:15px; line-height:1.8;">
                                Best regards,<br>
                                <strong>AgniTalk Support</strong><br>
                                Agni Systems PLC.
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td
                            align="center"
                            style="padding:20px 24px; border-top:1px solid #edf1f5;"
                        >
                            <p style="margin:0 0 8px; font-size:13px; line-height:1.6; color:#64748b;">
                                This email confirms an enquiry submitted through
                                the AgniTalk website.
                            </p>

                            <a
                                href="mailto:support@agnitalk.com"
                                style="font-size:13px; color:#003366; text-decoration:underline;"
                            >
                                support@agnitalk.com
                            </a>

                            <p style="margin:12px 0 0; font-size:12px; color:#64748b;">
                                &copy; {{ date('Y') }} Agni Systems PLC.
                            </p>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>
</body>
</html>