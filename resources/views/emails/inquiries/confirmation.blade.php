<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>We have received your enquiry — AgniTalk</title>
</head>

<body style="margin:0; padding:0; background-color:#F8F9FA; font-family:Arial,Helvetica,sans-serif; color:#334155;">

    <table
        role="presentation"
        width="100%"
        cellpadding="0"
        cellspacing="0"
        border="0"
        bgcolor="#F8F9FA"
    >
        <tr>
            <td align="center" style="padding:32px 12px;">

                <table
                    role="presentation"
                    width="100%"
                    cellpadding="0"
                    cellspacing="0"
                    border="0"
                    bgcolor="#FFFFFF"
                    style="width:100%; max-width:600px; border:1px solid #E2E8F0; border-radius:12px;"
                >
                    {{-- Brand accent --}}
                    <tr>
                        <td
                            bgcolor="#FF5722"
                            height="5"
                            style="height:5px; font-size:0; line-height:0; border-radius:12px 12px 0 0;"
                        >&nbsp;</td>
                    </tr>

                    {{-- Logo --}}
                    <tr>
                        <td
                            align="center"
                            style="padding:28px 24px; border-bottom:1px solid #E2E8F0;"
                        >
                            @if (is_file(public_path('images/agni-logo.png')))
                                <img
                                    src="{{ $message->embed(public_path('images/agni-logo.png')) }}"
                                    alt="AgniTalk"
                                    width="150"
                                    style="display:block; width:150px; max-width:100%; height:auto; border:0;"
                                >
                            @else
                                <p style="margin:0; font-size:28px; font-weight:bold; color:#003366;">
                                    AgniTalk
                                </p>
                            @endif

                            <p style="margin:10px 0 0; font-size:12px; color:#64748B;">
                                by Agni Systems PLC.
                            </p>
                        </td>
                    </tr>

                    {{-- Message --}}
                    <tr>
                        <td style="padding:28px 24px;">
                            <h1 style="margin:0 0 20px; font-size:25px; line-height:1.4; color:#003366;">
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

                            {{-- Reference --}}
                            <table
                                role="presentation"
                                width="100%"
                                cellpadding="0"
                                cellspacing="0"
                                border="0"
                                bgcolor="#EDF7FC"
                                style="border:1px solid #D7EAF5; border-radius:8px;"
                            >
                                <tr>
                                    <td style="padding:18px; border-left:4px solid #006DA8;">
                                        <p style="margin:0 0 8px; font-size:12px; font-weight:bold; letter-spacing:1px; color:#006DA8;">
                                            YOUR ENQUIRY REFERENCE
                                        </p>

                                        <p style="margin:0; font-size:22px; line-height:1.4; font-weight:bold; color:#003366;">
                                            {{ $reference }}
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:24px 0; font-size:15px; line-height:1.7;">
                                To share more information, reply to this email
                                and include your reference number.
                            </p>

                            {{-- Website button --}}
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
                                        style="border-radius:8px;"
                                    >
                                        <a
                                            href="https://agnitalk.com"
                                            style="display:inline-block; padding:14px 26px; border:1px solid #003366; border-radius:8px; font-size:15px; line-height:1.4; font-weight:bold; color:#FFFFFF; text-decoration:none;"
                                        >
                                            Visit AgniTalk
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:28px 0 0; font-size:15px; line-height:1.8;">
                                Best regards,<br>
                                <strong style="color:#003366;">
                                    AgniTalk Customer Care
                                </strong><br>
                                Agni Systems PLC.
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td
                            align="center"
                            bgcolor="#F8F9FA"
                            style="padding:22px 24px; border-top:1px solid #E2E8F0; border-radius:0 0 12px 12px;"
                        >
                            <p style="margin:0 0 12px; font-size:13px; line-height:1.7; color:#64748B;">
                                This email confirms an enquiry submitted through
                                the AgniTalk website.
                            </p>

                            <a
                                href="mailto:customer.care@agni.com"
                                style="font-size:14px; font-weight:bold; color:#006DA8; text-decoration:underline;"
                            >
                                customer.care@agni.com
                            </a>

                            <p style="margin:16px 0 0; font-size:12px; line-height:1.6; color:#64748B;">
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