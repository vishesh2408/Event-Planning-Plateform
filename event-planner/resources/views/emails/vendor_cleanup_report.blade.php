<p>Daily vendor cleanup report</p>

@if(empty($cleared))
    <p>No expired previous vendor secrets were cleared today.</p>
@else
    <p>The following vendor IDs had expired previous secrets cleared:</p>
    <ul>
        @foreach($cleared as $id)
            <li>Vendor #{{ $id }}</li>
        @endforeach
    </ul>
@endif
