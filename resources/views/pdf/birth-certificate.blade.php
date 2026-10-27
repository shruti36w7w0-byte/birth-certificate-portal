
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Birth Certificate</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 35px;
            color: #222;
        }
        .certificate {
            border: 5px double #333;
            padding: 30px;
            text-align: center;
        }
        h1 {
            font-size: 26px;
            margin-bottom: 5px;
        }
        h2 {
            font-size: 20px;
            margin-top: 30px;
        }
        .details {
            text-align: left;
            line-height: 2;
            margin-top: 25px;
        }
        .note {
            margin-top: 30px;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <h1>BIRTH CERTIFICATE</h1>
        <p>Birth Certificate Application Portal</p>
        <h2>Certificate Details</h2>

        <div class="details">
            <strong>Application Number:</strong>
            {{ $application->application_number }}<br>

            <strong>Baby Name:</strong>
            {{ $application->baby_name }}<br>

            <strong>Gender:</strong>
            {{ $application->gender }}<br>

            <strong>Date of Birth:</strong>
            {{ \Illuminate\Support\Carbon::parse($application->dob)->format('d-m-Y') }}<br>

            <strong>Mother's Name:</strong>
            {{ $application->mother_name }}<br>

            <strong>Father's Name:</strong>
            {{ $application->father_name }}<br>

            <strong>Hospital:</strong>
            {{ $application->hospital_name }}<br>

            <strong>Address:</strong>
            {{ $application->lane }}<br>

            <strong>Application Status:</strong>
            {{ $application->application_status }}<br>

            <strong>Approved On:</strong>
            {{ $application->approved_on
                ? \Illuminate\Support\Carbon::parse($application->approved_on)->format('d-m-Y')
                : 'N/A' }}
        </div>

        <p class="note">
            Demo certificate for project purposes only.
            This is not an official government-issued certificate.
        </p>
    </div>
</body>
</html>

