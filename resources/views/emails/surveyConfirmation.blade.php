<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Survey Confirmation</title>
</head>
<body>
<h1>Thank you for submitting your website data!</h1>

<p>We have received the following details:</p>
<ul>
    <li><strong>Concern Name:</strong> {{ $concernName }}</li>
    <li><strong>Website Link:</strong> {{ $websiteLink }}</li>
    <li><strong>SEO Report Path:</strong> {{ url($seoReportPath) }}</li>
</ul>

<p>If you have any questions or need further assistance, feel free to contact us.</p>

<p>Best regards,<br>Website Survey Team</p>
</body>
</html>
