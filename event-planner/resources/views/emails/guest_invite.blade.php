<p>Hello {{ $guest->name }},</p>
<p>You are invited to <strong>{{ $event->title }}</strong> at {{ $event->location }} on {{ $event->event_date }}.</p>
<p>Please confirm your attendance: <a href="{{ $rsvpUrl }}">RSVP here</a></p>
<p>Thanks.</p>
