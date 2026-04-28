<h2>Reservation Confirmed</h2>

<p>Hello {{ $reservation->guest_name }},</p>

<p>Your reservation has been confirmed.</p>

<p>
    <strong>Room:</strong> {{ $reservation->room->number }} - {{ $reservation->room->type }}<br>
    <strong>Check-in:</strong> {{ $reservation->check_in }}<br>
    <strong>Check-out:</strong> {{ $reservation->check_out }}<br>
    <strong>Status:</strong> {{ ucfirst($reservation->status) }}
</p>

<p>Your updated reservation PDF is attached to this email.</p>

<p>Thank you.</p>
