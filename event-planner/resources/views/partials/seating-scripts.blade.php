@php
    $seatingPayload = [
        'eventId' => $event->id,
        'arrangements' => $seatingArrangements->map(function ($s) {
            return [
                'id' => $s->id,
                'guest' => $s->guest ? [
                    'id' => $s->guest->id,
                'name' => $s->guest->name,
                ] : null,
                'seat_number' => $s->seat_number,
            ];
        })->values(),
        'guests' => $guests->map(function ($g) {
            return [
                'id' => $g->id,
                'name' => $g->name,
            ];
        })->values(),
        'tables' => ($tables ?? collect())->map(function ($t) {
            return [
                'id' => $t->id,
                'name' => $t->name,
                'seats_count' => $t->seats_count,
                'guests' => $t->guests->map(function ($tg) {
                    return [
                        'seat_number' => $tg->seat_number,
                        'guest' => $tg->guest ? [
                            'id' => $tg->guest->id,
                            'name' => $tg->guest->name,
                        ] : null,
                    ];
                })->values(),
            ];
        })->values(),
        'capacity' => (int) ($event->seating_capacity ?? 12),
        'assignEndpoint' => route('events.seating.store', $event),
        'baseUrl' => url(''),
    ];
@endphp

<script>
    window.__SEATING_DATA = @json($seatingPayload);
</script>
