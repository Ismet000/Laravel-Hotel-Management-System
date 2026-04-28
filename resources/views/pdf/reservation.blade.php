<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
        }

        h1 {
            margin-bottom: 20px;
        }

        .row {
            margin-bottom: 10px;
        }

        .label {
            font-weight: bold;
        }
    </style>

</head>

<body>

<h1>Reservation Details</h1>

<div class="row">
    <span class="label">Guest:</span>
    {{ $reservation->guest_name }}
</div>

<div class="row">
    <span class="label">Email:</span>
    {{ $reservation->guest_email }}
</div>

<div class="row">
    <span class="label">Phone:</span>
    {{ $reservation->phone }}
</div>

<div class="row">
    <span class="label">Room:</span>
    {{ $reservation->room->number }} - {{ $reservation->room->type }}
</div>

<div class="row">
    <span class="label">Check-in:</span>
    {{ $reservation->check_in }}
</div>

<div class="row">
    <span class="label">Check-out:</span>
    {{ $reservation->check_out }}
</div>

<div class="row">
    <span class="label">Status:</span>
    {{ ucfirst($reservation->status) }}
</div>

</body>
</html>
