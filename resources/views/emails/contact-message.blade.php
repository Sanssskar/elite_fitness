<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>New contact message</title>
</head>
<body style="margin:0;padding:0;background-color:#FBF8F5;font-family:Poppins,Arial,Helvetica,sans-serif;color:#1A1A1A;">

    {{-- Hidden preheader shown in the inbox list --}}
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;">
        {{ $contact->name }} ({{ $contact->interested_in }}): {{ \Illuminate\Support\Str::limit($contact->message, 90) }}
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#FBF8F5;">
        <tr>
            <td align="center" style="padding:32px 16px;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #E8F2F1;">

                    {{-- Wine → teal accent bar (echoes the logo lettering) --}}
                    <tr>
                        <td height="6" style="height:6px;line-height:6px;font-size:0;background-color:#8E1C54;background-image:linear-gradient(90deg,#8E1C54 0%,#105F60 100%);">&nbsp;</td>
                    </tr>

                    {{-- Header --}}
                    <tr>
                        <td align="center" style="background-color:#105F60;padding:36px 24px 32px;">
                            <p style="margin:0 0 10px;font-size:11px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:#E8F2F1;">
                                Elite Fitness Studio
                            </p>
                            <h1 style="margin:0;font-family:'Playfair Display',Georgia,'Times New Roman',serif;font-size:28px;line-height:1.3;font-weight:bold;color:#ffffff;">
                                You have a new inquiry
                            </h1>
                        </td>
                    </tr>

                    {{-- Interest badge --}}
                    <tr>
                        <td align="center" style="padding:28px 24px 8px;">
                            <span style="display:inline-block;padding:7px 18px;border-radius:999px;background-color:#E8F2F1;color:#0B4849;font-size:12px;font-weight:600;letter-spacing:1px;text-transform:uppercase;">
                                Interested in: {{ $contact->interested_in }}
                            </span>
                        </td>
                    </tr>

                    {{-- Contact details --}}
                    <tr>
                        <td style="padding:16px 32px 8px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="110" valign="top" style="padding:12px 0;border-bottom:1px solid #E8F2F1;font-size:11px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:#8E1C54;">Name</td>
                                    <td valign="top" style="padding:12px 0;border-bottom:1px solid #E8F2F1;font-size:15px;font-weight:600;color:#1A1A1A;">{{ $contact->name }}</td>
                                </tr>
                                <tr>
                                    <td valign="top" style="padding:12px 0;border-bottom:1px solid #E8F2F1;font-size:11px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:#8E1C54;">Email</td>
                                    <td valign="top" style="padding:12px 0;border-bottom:1px solid #E8F2F1;font-size:15px;">
                                        <a href="mailto:{{ $contact->email }}" style="color:#105F60;text-decoration:none;">{{ $contact->email }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td valign="top" style="padding:12px 0;font-size:11px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:#8E1C54;">Phone</td>
                                    <td valign="top" style="padding:12px 0;font-size:15px;">
                                        <a href="tel:{{ preg_replace('/[^\d+]/', '', $contact->phone) }}" style="color:#105F60;text-decoration:none;">{{ $contact->phone }}</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Message --}}
                    <tr>
                        <td style="padding:16px 32px 8px;">
                            <p style="margin:0 0 10px;font-size:11px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:#8E1C54;">Message</p>
                            <div style="padding:18px 20px;background-color:#FBF8F5;border-left:4px solid #8E1C54;border-radius:8px;font-size:15px;line-height:1.7;color:#1A1A1A;white-space:pre-wrap;">{{ $contact->message }}</div>
                        </td>
                    </tr>

                    {{-- Reply button --}}
                    <tr>
                        <td align="center" style="padding:28px 32px 12px;">
                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center" bgcolor="#8E1C54" style="border-radius:999px;">
                                        <a href="mailto:{{ $contact->email }}?subject={{ rawurlencode('Re: Your inquiry at Elite Fitness Studio') }}"
                                           style="display:inline-block;padding:14px 36px;font-size:14px;font-weight:600;letter-spacing:0.5px;color:#ffffff;text-decoration:none;border-radius:999px;">
                                            Reply to {{ $contact->name }}
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td align="center" style="padding:20px 32px 32px;">
                            <p style="margin:0;font-size:12px;line-height:1.6;color:#3E5868;">
                                Received {{ $contact->created_at->format('M d, Y \a\t h:i A') }}<br>
                                Sent from the contact form on your website. You can also just hit Reply.
                            </p>
                        </td>
                    </tr>

                </table>

                <p style="margin:18px 0 0;font-size:11px;letter-spacing:1px;color:#3E5868;">
                    &copy; {{ date('Y') }} Elite Fitness Studio
                </p>

            </td>
        </tr>
    </table>
</body>
</html>
