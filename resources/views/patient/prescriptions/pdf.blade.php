<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Prescription #{{ $appointment->id }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.6; }
        .header { text-align: center; border-bottom: 2px solid #2dd4bf; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { color: #1e293b; margin: 0; }
        .header p { color: #64748b; font-size: 14px; margin: 5px 0 0; }
        .info-grid { width: 100%; margin-bottom: 30px; }
        .info-grid td { vertical-align: top; width: 50%; }
        .label { font-weight: bold; color: #64748b; font-size: 12px; text-transform: uppercase; margin-bottom: 5px; }
        .value { color: #1e293b; font-weight: bold; font-size: 16px; }
        .section-title { color: #2dd4bf; font-weight: bold; border-bottom: 1px solid #e2e8f0; padding-bottom: 5px; margin-bottom: 15px; margin-top: 30px; }
        .details { margin-bottom: 20px; }
        .medicine-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .medicine-table th { background: #f8fafc; text-align: left; padding: 10px; border-bottom: 2px solid #e2e8f0; font-size: 12px; }
        .medicine-table td { padding: 10px; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>HealthAI Systems</h1>
        <p>{{ $appointment->branch->name }} | {{ $appointment->branch->address }}</p>
    </div>

    <table class="info-grid">
        <tr>
            <td>
                <div class="label">Patient Name</div>
                <div class="value">{{ $appointment->patient->user->name }}</div>
                <p style="font-size: 12px; margin: 3px 0;">Gender: {{ ucfirst($appointment->patient->gender) }} | Age: {{ \Carbon\Carbon::parse($appointment->patient->date_of_birth)->age }}</p>
            </td>
            <td style="text-align: right;">
                <div class="label">Doctor</div>
                <div class="value">Dr. {{ $appointment->doctor->user->name }}</div>
                <p style="font-size: 12px; margin: 3px 0;">{{ $appointment->doctor->specialization }}</p>
            </td>
        </tr>
    </table>

    <table class="info-grid">
        <tr>
            <td>
                <div class="label">Appointment Date</div>
                <div class="value">{{ $appointment->appointment_date->format('d M, Y') }}</div>
            </td>
            <td style="text-align: right;">
                <div class="label">Booking ID</div>
                <div class="value">#BK-{{ str_pad($appointment->id, 5, '0', STR_PAD_LEFT) }}</div>
            </td>
        </tr>
    </table>

    <div class="section-title">DIAGNOSIS</div>
    <div class="details">{{ $prescription->diagnosis }}</div>

    <div class="section-title">MEDICINES</div>
    <table class="medicine-table">
        <thead>
            <tr>
                <th>Medicine Name</th>
                <th>Dosage</th>
                <th>Instruction</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prescription->medicines as $medicine)
                <tr>
                    <td>{{ $medicine['name'] }}</td>
                    <td>{{ $medicine['dosage'] }}</td>
                    <td>{{ $medicine['instruction'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">ADDITIONAL INSTRUCTIONS</div>
    <div class="details">{{ $prescription->instructions }}</div>

    <div class="footer">
        This is a computer-generated prescription from HealthAI. Verified by Dr. {{ $appointment->doctor->user->name }}.
    </div>
</body>
</html>
