<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Contact Message | {{ config('app.name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <style>
        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .email-wrapper {
            width: 100%;
            background-color: #f3f4f6;
            padding: 40px 0;
        }
        .email-content {
            max-width: 600px;
            background-color: #ffffff;
            margin: auto;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .email-header {
            background-color: #313690;
            padding: 25px;
            text-align: center;
        }
        .email-header img {
            max-width: 160px;
            height: auto;
        }
        .email-header h1 {
            color: #ffffff;
            font-size: 22px;
            margin: 0;
        }
        .email-body {
            padding: 30px;
        }
        .email-body h2 {
            color: #313690;
            font-size: 20px;
            margin-bottom: 15px;
        }
        .email-body p {
            font-size: 15px;
            line-height: 1.7;
            margin: 8px 0;
        }
        .details {
            background: #f1f3ff;
            border-left: 4px solid #313690;
            padding: 15px 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .details p {
            margin: 4px 0;
        }
        .message-box {
            background-color: #fafafa;
            border-radius: 8px;
            padding: 15px;
            border: 1px solid #e5e7eb;
            font-style: italic;
        }
        .button {
            display: inline-block;
            background-color: #313690;
            color: #fff !important;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 6px;
            margin-top: 20px;
            font-weight: 600;
        }
        .email-footer {
            text-align: center;
            padding: 20px;
            font-size: 13px;
            color: #888;
        }
        .email-footer a {
            color: #313690;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-content">
            <div class="email-header">
                {{-- <img src="{{ asset('assets/images/creative-graphicxs-logo.png') }}" alt="{{ config('app.name') }} Logo"> --}}
                <h1>New Contact Message</h1>
            </div>
            <div class="email-body">
                <h2>📩 You’ve received a new message!</h2>
                <p>Hello Admin,</p>
                <p>Someone has just sent a message from the website contact form.</p>

                <div class="details">
                    <p><strong>Name:</strong> {{ $data['name'] }}</p>
                    <p><strong>Email:</strong> {{ $data['email'] }}</p>
                </div>

                <div class="message-box">
                    "{{ $data['message'] }}"
                </div>

                <p>
                    <a href="mailto:{{ $data['email'] }}" class="button">Reply to {{ $data['name'] }}</a>
                </p>

                <p>Best regards,<br><strong>{{ config('app.name') }} Team</strong></p>
            </div>

            <div class="email-footer">
                <p>© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        
            </div>
        </div>
    </div>
</body>
</html>
