<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>

        @page {
            margin: 40px;
            size: A4;
        }

        body {
            font-family: 'Helvetica', Arial, sans-serif;
            background-color: #f9fafb;
            color: #111827;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            padding: 20px 40px;
            box-sizing: border-box;
        }

        h1, h2, h4 {
            margin: 0;
            color: #111827;
        }

        h1 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 24px;
        }

        h2 {
            font-size: 20px;
            font-weight: 600;
        }

        h4 {
            font-size: 18px;
            font-weight: 600;
        }

        p {
            margin: 2px 0;
            color: #374151;
            font-size: 14px;
        }

        .header,
        .info-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 24px;
        }

        .org-info {
            text-align: right;
        }


        .info-section {
            display: flex;
            justify-content: space-between;
            background-color: #e5e7eb;
            padding: 12px;
            border-radius: 4px;
        }

        .logo {
            height: 90px;
        }

        .details {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .section {
            margin-bottom: 32px;
        }

        .section-content {
            border-top: 2px solid #e5e7eb;
            border-bottom: 2px solid #e5e7eb;
            padding: 8px 0;
        }

        .section-content p span {
            font-weight: bold;
            display: inline-block;
            min-width: 130px;
        }

        .totals {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 32px;
        }

        .total-box {
            width: 100%;
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            border-top: 2px solid #e5e7eb;
            padding-top: 8px;
        }

        .notes {
            background-color: #fefce8;
            border-left: 4px solid #facc15;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .important {
            background-color: #fee2e2;
            border-left: 4px solid #f87171;
            padding: 12px;
            border-radius: 4px;
        }

        .important p {
            color: #b91c1c;
        }

        .bold {
            font-weight: 600;
        }

        .text-gray {
            color: #4b5563;
        }

        .small {
            font-size: 12px;
        }

    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <img src="data:image/svg+xml;base64,{{ base64_encode(file_get_contents(public_path('assets/images/logo.svg'))) }}" height="80" alt="logo">
        <div class="org-info">
            <h2 class="text-2xl text-gray-900 font-medium mb-2">Dog invoice</h2>
            <p class="text-gray-600 font-bold">{{ strtoupper(config('app.organization.name')) }}</p>
            <p class="text-gray-600">{{config('app.organization.phone')}}</p>
            <p class="text-gray-600">{{config('app.organization.email')}}</p>
            <p class="text-gray-600">{{config('app.organization.address')}}</p>
        </div>
    </div>

    <div class="info-section">
        <div>
            <h2>Bill To</h2>
            <p>{{ $invoice->client_name }}</p>
            <p>{{ $invoice->client_phone }}</p>
            <p>{{ $invoice->client_email }}</p>
            <p>{{ $invoice->client_address }}</p>
        </div>

        <div class="details">
            <p><span>Invoice No:</span> {{ $invoice->invoice_number }}</p>
            <p><span>Invoice Date:</span> {{ $invoice->created_at }}</p>
        </div>
    </div>

    <div class="section">
        <h4>Dog Info</h4>
        <div class="section-content">
            <p><span>Serial No:</span> {{ $dog->serial_no }}</p>
            <p><span>Name:</span> {{ $dog->name }}</p>
            <p><span>Age:</span> {{ $dog->age }}</p>
            <p><span>Gender:</span> {{ $dog->gender }}</p>
            <p><span>Class:</span> {{ $dog->class }}</p>
            <p><span>Color:</span> {{ $dog->color }}</p>
        </div>
    </div>

    <div class="section">
        <h4>Payment Info</h4>
        <div class="section-content">
            <p><span>Payment Type:</span> {{ $invoice->payment_type }}</p>
            <p><span>Payment Method:</span> {{ $invoice->payment_method }}</p>
            <p><span>Currency:</span> {{ $invoice->currency }}</p>
            <p><span>Amount:</span> {{ $invoice->price }}</p>
            <p><span>Retainer Paid:</span> {{ $invoice->deposit ?: '-' }}</p>
            <p><span>Amount Due:</span> {{ $invoice->price }}</p>
        </div>
    </div>

    <div class="totals">
        <div class="total-box">
            <span>Total: </span>
            <span>${{ number_format($invoice->price, 2) }}</span>
        </div>
    </div>

    @if($invoice->note)
        <div class="notes">
            <p class="bold">Notes:</p>
            <p>{{ $invoice->note }}</p>
        </div>
    @endif

    <div class="important">
        <p class="bold">Important:</p>
        <p>This invoice shall remain valid for forty-eight (48) hours from the date of issuance for the purpose of securing full payment or the agreed-upon initial deposit. Payment must be made within this period to confirm reservation of the specified dog. <br> This document does not constitute proof of payment and shall not be considered a binding sales agreement or transfer of ownership until the deposit or full payment has been received and acknowledged by SY TITAN.</p>
    </div>

</div>
</body>
</html>
