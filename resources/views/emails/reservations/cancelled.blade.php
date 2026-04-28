<h2>Reservation Cancelled</h2>

<p>Hello {{ $reservation->guest_name }},</p>

<p>We are sorry, but your reservation has been cancelled.</p>

<p>
    <strong>Room:</strong> {{ $reservation->room->number }} - {{ $reservation->room->type }}<br>
    <strong>Check-in:</strong> {{ $reservation->check_in }}<br>
    <strong>Check-out:</strong> {{ $reservation->check_out }}<br>
    <strong>Status:</strong> {{ ucfirst($reservation->status) }}
</p>

<p>Your reservation PDF is attached to this email.</p>

<p>If needed, please contact us for more information.</p>
