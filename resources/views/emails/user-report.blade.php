<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Report</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; padding: 20px;">
    <h2>New User Report</h2>
    <table style="border-collapse: collapse;">
        <thead>
            <tr>
                <th scope="col" style="text-align:left; padding: 8px;">Field</th>
                <th scope="col" style="text-align:left; padding: 8px;">Value</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 8px;"><strong>Reporter Name</strong></td>
                <td style="padding: 8px;">{{ $reporterName }}</td>
            </tr>
            <tr>
                <td style="padding: 8px;"><strong>Reporter User ID</strong></td>
                <td style="padding: 8px;">{{ $reporterUserId }}</td>
            </tr>
            <tr>
                <td style="padding: 8px;"><strong>Reported Name</strong></td>
                <td style="padding: 8px;">{{ $reportedName }}</td>
            </tr>
            <tr>
                <td style="padding: 8px;"><strong>Reported User ID</strong></td>
                <td style="padding: 8px;">{{ $reportedUserId }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; vertical-align: top;"><strong>Reason</strong></td>
                <td style="padding: 8px;">{{ $reportReason }}</td>
            </tr>
        </tbody>
    </table>
    <hr style="margin-top: 24px;">
    <p style="font-size: 12px; color: #888;">
        This email was generated automatically by the MyPathPal platform.
    </p>
</body>
</html>
