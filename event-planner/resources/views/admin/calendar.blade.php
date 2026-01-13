{{-- @extends('layouts.app')

@section('title', 'Event Calendar')

@section('content')
<div class="container mx-auto">
    <h2 class="text-2xl font-semibold mb-4">Event Calendar</h2>

    <div id="calendar"></div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@3.2.0/dist/fullcalendar.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@3.2.0/dist/fullcalendar.min.css">
<script>
    $(document).ready(function() {
        $('#calendar').fullCalendar({
            events: [
                @foreach($events as $event)
                    {
                        title: "{{ $event->name }}",
                        start: "{{ $event->event_date }}",
                        description: "{{ $event->description }}"
                    },
                @endforeach
            ]
        });
    });
</script>
@endpush
@endsection --}}



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Calendar</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@3.2.0/dist/fullcalendar.min.css">
    <!-- inline calendar styles removed; use Tailwind utilities or FullCalendar theming -->
</head>
<body>
            
         @extends('layouts.app')
            
            @section('title', 'Event Calendar')
            
            @section('content') 
    <div class="container">
        <h2 class="calendar-heading">Event Calendar</h2>
        <div id="calendar"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@3.2.0/dist/fullcalendar.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#calendar').fullCalendar({
                header: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'month,agendaWeek,agendaDay'
                },
                events: [
                    @foreach($events as $event)
                        {
                            title: "{{ $event->name }}",
                            start: "{{ $event->event_date }}",
                            description: "{{ $event->description }}"
                        },
                    @endforeach
                ],
                eventRender: function(event, element) {
                    element.find('.fc-title').append("<br/>" + event.description);
                }
            });
        });
    </script>
</body>
</html>
