<!DOCTYPE html>
<html lang="he" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>פנייה חדשה – אוזניות אישיות</title>
</head>

<body style="margin: 0; padding: 0; background-color: #eef2f6; font-family: Arial, sans-serif; color: #102033; direction: rtl;">
    <div style="padding: 32px 16px;">
        <div style="max-width: 680px; margin: 0 auto;">
            <div
                style="background: linear-gradient(135deg, #0f172a 0%, #16324f 100%); border-radius: 24px 24px 0 0; padding: 28px 32px; color: #ffffff;">
                <div
                    style="display: inline-block; font-size: 12px; letter-spacing: 1.4px; color: #c8d6e5; padding: 6px 10px; border: 1px solid rgba(255,255,255,0.18); border-radius: 999px;">
                    🎧 אוזניות אישיות
                </div>
                <h1 style="margin: 18px 0 10px; font-size: 28px; line-height: 1.3; font-weight: 700; color: #ffffff;">
                    פנייה חדשה לאוזניות אישיות
                </h1>
            </div>

            <div
                style="background-color: #ffffff; border: 1px solid #d9e3ee; border-top: 0; border-radius: 0 0 24px 24px; overflow: hidden; box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);">

                {{-- Questionnaire answers --}}
                <div style="padding: 28px 32px 4px;">
                    <div style="font-size: 12px; letter-spacing: 1px; color: #64748b; margin-bottom: 14px;">
                        תשובות השאלון
                    </div>
                    <table role="presentation" style="width: 100%; border-collapse: separate; border-spacing: 0 12px;">
                        @foreach ($answers as $label => $value)
                            <tr>
                                <td
                                    style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 18px;">
                                    <div style="font-size: 13px; color: #64748b; margin-bottom: 6px;">{{ $label }}</div>
                                    <div style="font-size: 17px; font-weight: 700; color: #0f172a;">{{ $value }}</div>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>

                {{-- Contact details --}}
                <div style="padding: 18px 32px 4px;">
                    <div style="font-size: 12px; letter-spacing: 1px; color: #64748b; margin-bottom: 14px;">
                        פרטי יצירת קשר
                    </div>
                    <table role="presentation" style="width: 100%; border-collapse: separate; border-spacing: 0 12px;">
                        <tr>
                            <td style="width: 50%; padding-left: 7px; vertical-align: top;">
                                <div
                                    style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 18px;">
                                    <div style="font-size: 13px; color: #64748b; margin-bottom: 6px;">שם</div>
                                    <div style="font-size: 17px; font-weight: 700; color: #0f172a;">
                                        {{ $email->full_name }}</div>
                                </div>
                            </td>
                            <td style="width: 50%; padding-right: 7px; vertical-align: top;">
                                <div
                                    style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 18px;">
                                    <div style="font-size: 13px; color: #64748b; margin-bottom: 6px;">ארגון</div>
                                    <div style="font-size: 17px; font-weight: 700; color: #0f172a;">
                                        {{ $email->company_name }}</div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%; padding-left: 7px; vertical-align: top;">
                                <div
                                    style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 18px;">
                                    <div style="font-size: 13px; color: #64748b; margin-bottom: 6px;">טלפון</div>
                                    <div style="font-size: 16px; font-weight: 700; color: #0f172a;">
                                        {{ $email->phone }}</div>
                                </div>
                            </td>
                            <td style="width: 50%; padding-right: 7px; vertical-align: top;">
                                <div
                                    style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 18px;">
                                    <div style="font-size: 13px; color: #64748b; margin-bottom: 6px;">אימייל</div>
                                    <div style="font-size: 16px; font-weight: 700; color: #0f172a;">
                                        {{ $email->email }}</div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>

                <div style="padding: 14px 32px 28px;">
                    <div
                        style="border-top: 1px solid #e2e8f0; padding-top: 18px; font-size: 13px; line-height: 1.7; color: #64748b;">
                        ניתן להשיב ישירות למייל זה כדי לחזור אל <strong
                            style="color: #0f172a;">{{ $email->email }}</strong>.
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
