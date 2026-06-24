<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>New Inquiry</title>
    </head>

    <body style="margin:0; padding:0; background:#f4f7fb; font-family:Arial, sans-serif;">
        <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f7fb; padding:20px;">
            <tr>
                <td align="center">
                    <table width="100%" style="max-width:650px; background:#ffffff; border-radius:12px; overflow:hidden;">

                        <!-- HEADER -->
                        <tr>
                            <td style="background:#0ea5e9; padding:25px; text-align:center; color:#fff;">
                                <h2 style="margin:0;">New Property Inquiry</h2>
                            </td>
                        </tr>

                        <!-- CONTENT -->
                        <tr>
                            <td style="padding:25px;">
                                <h3 style="margin-top:0; color:#111827;">
                                    Customer Details
                                </h3>

                                <p><strong>Name:</strong> {{ $data->first_name }} {{ $data->last_name }}</p>
                                <p><strong>Email:</strong> {{ $data->email }}</p>
                                <p><strong>Phone:</strong> {{ $data->phone }}</p>

                                @if($data->location)
                                    <p><strong>Location:</strong> {{ $data->location }}</p>
                                @endif

                                <hr style="margin:20px 0;">

                                <h3 style="color:#111827;">Inquiry Details</h3>
                                <p><strong>Property Type:</strong> {{ $data->property->name ?? '' }}</p>
                                <p><strong>Budget:</strong> {{ $data->budget }}</p>
                                <p><strong>Inquiry Type:</strong> {{ ucfirst($data->inquiry_type) }}</p>

                                <p><strong>Message:</strong></p>

                                <div style="background:#f9fafb; padding:15px; border-radius:8px; color:#333;">
                                    {{ $data->message }}
                                </div>
                            </td>
                        </tr>

                        <!-- FOOTER -->
                        <tr>
                            <td style="background:#f9fafb; padding:15px; text-align:center; font-size:12px; color:#999;">
                                © {{ date('Y') }} Real Estate
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
</html>