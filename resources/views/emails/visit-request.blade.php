<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>New Property Inquiry</title>
    </head>

    <body style="margin:0; padding:0; background:#f4f7fb; font-family:Arial, sans-serif;">

        <table width="100%" style="background:#f4f7fb; padding:20px;">
            <tr>
                <td align="center">

                    <table width="100%" style="max-width:650px; background:#ffffff; border-radius:16px; overflow:hidden;">

                        <!-- HEADER -->
                        <tr>
                            <td style="background:#0ea5e9; padding:30px; text-align:center;">
                                <h1 style="margin:0; color:#fff; font-size:26px;">
                                    New Property Inquiry
                                </h1>

                                <p style="margin:8px 0 0; color:#dbeafe; font-size:14px;">
                                    A new lead has been submitted from your website
                                </p>
                            </td>
                        </tr>

                        <!-- BODY -->
                        <tr>
                            <td style="padding:25px;">

                                <!-- PROPERTY -->
                                <h2 style="margin:0; font-size:22px; color:#111827;">
                                    {{ $visit->property->title }}
                                </h2>

                                <p style="margin:6px 0 15px; color:#6b7280;">
                                    📍 {{ $visit->property->location }}
                                </p>

                                <!-- BADGES -->
                                <table>
                                    <tr>

                                        <td style="padding-right:10px;">
                                            <span style="background:#e0f2fe; color:#0284c7; padding:5px 10px; border-radius:999px; font-size:12px;">
                                                Inquiry Type:- {{ ucfirst($visit->inquiry_type ?? 'Inquiry') }}
                                            </span>
                                        </td>

                                        @if($visit->date)
                                            <td>
                                                <span style="background:#dcfce7; color:#16a34a; padding:5px 10px; border-radius:999px; font-size:12px;">
                                                    📅 {{ $visit->date ? \Carbon\Carbon::parse($visit->date)->format('d M Y') : '-' }}
                                                </span>
                                            </td>
                                        @endif

                                    </tr>
                                </table>

                                <hr style="border:none; border-top:1px solid #eee; margin:20px 0;">

                                <!-- PROPERTY DETAILS -->
                                <h3 style="margin-bottom:10px; color:#111827;">Property Details</h3>

                                <p style="margin:0; color:#374151;">
                                    <strong>Property Type:</strong> {{ $visit->property->propertyType->name ?? '-' }}<br>
                                    <strong>Price:</strong> ₹ {{ $visit->property->sale_price ?? 'On Request' }}<br>
                                    <strong>Size:</strong> {{ $visit->property->building_size }} {{ $visit->property->building_size_unit }}
                                </p>

                                <!-- VIEW PROPERTY BUTTON -->
                                <table width="100%" border="0" cellspacing="0" cellpadding="0" style="margin:20px 0;">
                                    <tr>
                                        <td align="center">
                                            <a href="{{ config('app.frontend_url') . '/propertY/' . $visit->property->id }}"
                                            style="display:inline-block; background:#0ea5e9; color:#ffffff; text-decoration:none;
                                                    padding:12px 22px; border-radius:8px; font-weight:bold; font-size:14px;">
                                                View Property
                                            </a>
                                        </td>
                                    </tr>
                                </table>

                                <hr style="border:none; border-top:1px solid #eee; margin:20px 0;">

                                <!-- CUSTOMER -->
                                <h3 style="margin-bottom:10px; color:#111827;">Customer Details</h3>

                                <p style="margin:0; color:#374151; line-height:24px;">
                                    <strong>Name:</strong> {{ $visit->name }}<br>
                                    <strong>Email:</strong> {{ $visit->email }}<br>
                                    <strong>Phone:</strong> {{ $visit->phone }}
                                </p>

                                <!-- MESSAGE -->
                                @if($visit->message)
                                <div style="margin-top:20px; padding:15px; background:#f9fafb; border-left:4px solid #0ea5e9; border-radius:8px;">
                                    <strong style="display:block; margin-bottom:8px;">Message</strong>
                                    <span style="color:#4b5563;">{{ $visit->message }}</span>
                                </div>
                                @endif

                            </td>
                        </tr>

                        <!-- FOOTER -->
                        <tr>
                            <td style="text-align:center; padding:15px; font-size:12px; color:#9ca3af; background:#f9fafb;">
                                © {{ date('Y') }} Real Estate CRM System
                            </td>
                        </tr>

                    </table>

                </td>
            </tr>
        </table>
    </body>
</html>