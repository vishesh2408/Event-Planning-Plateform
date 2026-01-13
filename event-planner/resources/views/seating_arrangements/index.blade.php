<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seating Arrangements for {{ $event->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/seating.js'])
    @include('partials.seating-styles')
</head>
<body>
    @php
        $capacity = (int) ($event->seating_capacity ?? 12);
        $assignedGuestIds = collect();

        if (isset($tables) && $tables->count()) {
            foreach ($tables as $table) {
                foreach ($table->guests as $tableGuest) {
                    if ($tableGuest->guest) {
                        $assignedGuestIds->push($tableGuest->guest->id);
                    }
                }
            }
        }

        foreach ($seatingArrangements as $arrangement) {
            if ($arrangement->guest) {
                $assignedGuestIds->push($arrangement->guest->id);
            }
        }

        $assignedGuestIds = $assignedGuestIds->unique()->filter();

        $unassignedGuests = $guests->filter(fn ($guest) => !$assignedGuestIds->contains($guest->id))->values();

        $fallbackSeats = collect(range(1, $capacity))->map(function ($index) use ($seatingArrangements) {
            $seatId = 'seat-' . $index;
            $label = 'Seat ' . $index;
            $assignment = $seatingArrangements->first(function ($arrangement) use ($seatId, $label) {
                return $arrangement->seat_number === $seatId || $arrangement->seat_number === $label;
            });

            return [
                'id' => $seatId,
                'label' => $label,
                'guest' => $assignment && $assignment->guest ? $assignment->guest : null,
            ];
        });
    @endphp
    <div class="container" data-seating-root data-seat-capacity="{{ $capacity }}">
        <h1>Seating Arrangements for {{ $event->name }}</h1>

        <div style="display:flex;gap:1.5rem;align-items:flex-start;">
            <div style="flex:1;">
                <h2 style="margin-bottom:0.5rem">Guests</h2>
                <ul data-guest-list @if($unassignedGuests->isEmpty()) hidden @endif style="list-style:none;padding:0;border:1px solid #ddd;border-radius:6px;padding:8px;min-height:200px;background:#fff">
                    @foreach($unassignedGuests as $guest)
                        <li
                            style="padding:6px;border-bottom:1px solid #f0f0f0;cursor:grab;"
                            data-guest-id="{{ $guest->id }}"
                            data-guest-name="{{ e($guest->name) }}"
                            draggable="true">
                            {{ $guest->name }}
                        </li>
                    @endforeach
                </ul>
                <p data-guest-empty @if($unassignedGuests->isNotEmpty()) hidden @endif>No unassigned guests.</p>
            </div>

            <div style="flex:2;">
                <h2 style="margin-bottom:0.5rem">Seating Chart</h2>
                @if(auth()->id() === $event->user_id)
                    <form action="{{ route('events.tables.store', $event) }}" method="POST" style="display:flex;gap:8px;margin-bottom:12px;align-items:center">
                        @csrf
                        <input type="text" name="name" placeholder="Table name (optional)" style="padding:6px;border:1px solid #ddd;border-radius:4px" />
                        <input type="number" name="seats_count" min="1" max="200" placeholder="Seats" style="width:80px;padding:6px;border:1px solid #ddd;border-radius:4px" />
                        <button type="submit" style="padding:6px 10px;background:#10b981;color:#fff;border-radius:6px;border:none;cursor:pointer">Create table</button>
                    </form>
                @endif
                <div>
                    @if(isset($tables) && $tables->count())
                        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px">
                            @foreach($tables as $table)
                                <div
                                    class="table-card"
                                    id="table-card-{{ $table->id }}"
                                    data-table-card="{{ $table->id }}"
                                    data-update-url="{{ route('events.tables.update', [$event, $table]) }}"
                                    data-delete-url="{{ route('events.tables.destroy', [$event, $table]) }}"
                                    style="background:#fff;border:1px solid #e6e6e6;padding:12px;border-radius:8px">
                                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                                        <strong>{{ $table->name ?? 'Table '.$table->id }}</strong>
                                        <div style="display:flex;gap:8px;align-items:center">
                                            <small id="table-seats-{{ $table->id }}">{{ $table->seats_count }} seats</small>
                                            @if(auth()->id() === $event->user_id)
                                                <button type="button" onclick="openEditModal({{ $table->id }}, {!! json_encode($table->name) !!}, {{ $table->seats_count }})" style="background:#fff;border:1px solid #e6e6e6;padding:6px;border-radius:6px;cursor:pointer">Edit</button>
                                                <button type="button" onclick="openDeleteModal({{ $table->id }})" style="background:#fee2e2;border:1px solid #fecaca;padding:6px;border-radius:6px;cursor:pointer">Delete</button>
                                            @endif
                                        </div>
                                    </div>
                                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px">
                                        @for($i=1;$i<=$table->seats_count;$i++)
                                            @php
                                                $seatLabel = 'table-'.$table->id.'-seat-'.$i;
                                                $tg = $table->guests->firstWhere('seat_number', $i);
                                                $seatGuest = $tg && $tg->guest ? $tg->guest : null;
                                            @endphp
                                            <div
                                                class="seat"
                                                data-seat-id="{{ $seatLabel }}"
                                                data-seat-label="Seat {{ $i }}"
                                                data-seat-dropzone
                                                @if($seatGuest)
                                                    data-guest-id="{{ $seatGuest->id }}"
                                                    data-guest-name="{{ e($seatGuest->name) }}"
                                                @endif
                                                tabindex="0"
                                                aria-label="{{ ($table->name ?? 'Table '.$table->id) . ' seat '.$i }}"
                                                style="min-height:56px;border:1px dashed #cbd5e1;border-radius:6px;padding:8px;background:#fff">
                                                <div style="font-weight:600;margin-bottom:6px;">Seat {{ $i }}</div>
                                                <div data-seat-guest @if(!$seatGuest) hidden @endif>
                                                    <div style="padding:4px;background:#eef2ff;border-radius:4px;margin-bottom:6px" data-seat-guest-name>{{ $seatGuest?->name }}</div>
                                                    <button type="button" data-seat-clear style="background:#fee2e2;border:1px solid #fecaca;padding:4px;border-radius:4px;cursor:pointer">Clear</button>
                                                </div>
                                                <div data-seat-empty style="min-height:28px;color:#94a3b8" @if($seatGuest) hidden @endif>(empty)</div>
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px">
                            @foreach($fallbackSeats as $seat)
                                @php($guest = $seat['guest'])
                                <div
                                    class="seat"
                                    data-seat-id="{{ $seat['id'] }}"
                                    data-seat-label="{{ $seat['label'] }}"
                                    data-seat-dropzone
                                    @if($guest)
                                        data-guest-id="{{ $guest->id }}"
                                        data-guest-name="{{ e($guest->name) }}"
                                    @endif
                                    tabindex="0"
                                    aria-label="{{ $seat['label'] }}"
                                    style="min-height:70px;border:1px dashed #cbd5e1;border-radius:6px;padding:8px;background:#fff">
                                    <div style="font-weight:600;margin-bottom:6px;">{{ $seat['label'] }}</div>
                                    <div data-seat-guest @if(!$guest) hidden @endif>
                                        <div style="padding:4px;background:#eef2ff;border-radius:4px;margin-bottom:6px" data-seat-guest-name>{{ $guest?->name }}</div>
                                        <button type="button" data-seat-clear style="background:#fee2e2;border:1px solid #fecaca;padding:4px;border-radius:4px;cursor:pointer">Clear</button>
                                    </div>
                                    <div data-seat-empty style="min-height:28px;color:#94a3b8" @if($guest) hidden @endif>(empty)</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <form id="seating-form" method="POST" class="hidden">
            @csrf
        </form>
    </div>

    <!-- Table Edit Modal -->
    <div id="table-edit-modal" role="dialog" aria-modal="true" aria-hidden="true" style="display:none;position:fixed;inset:0;align-items:center;justify-content:center;background:rgba(0,0,0,0.4);z-index:9999">
        <div id="table-edit-dialog" style="background:#fff;color:#111;padding:16px;border-radius:8px;max-width:420px;width:100%;box-shadow:0 8px 30px rgba(0,0,0,0.25)" tabindex="-1">
            <h3 style="margin:0 0 8px 0">Edit Table</h3>
            <form id="table-edit-form" onsubmit="submitEditModal(event)">
                <input type="hidden" id="edit-table-id" name="table_id" />
                <div style="margin-bottom:8px">
                    <label for="edit-table-name" style="display:block;font-weight:600;margin-bottom:4px">Table name</label>
                    <input id="edit-table-name" name="name" type="text" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:6px" />
                </div>
                <div style="margin-bottom:12px">
                    <label for="edit-table-seats" style="display:block;font-weight:600;margin-bottom:4px">Seats count</label>
                    <input id="edit-table-seats" name="seats_count" type="number" min="1" max="200" style="width:120px;padding:8px;border:1px solid #ddd;border-radius:6px" />
                </div>
                <div style="display:flex;gap:8px;justify-content:flex-end">
                    <button type="button" id="edit-cancel" onclick="closeEditModal()" style="background:#efefef;border:none;padding:8px 12px;border-radius:6px">Cancel</button>
                    <button type="submit" id="edit-save" style="background:#10b981;color:#fff;border:none;padding:8px 12px;border-radius:6px">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete confirmation modal -->
    <div id="table-delete-modal" role="dialog" aria-modal="true" aria-hidden="true" style="display:none;position:fixed;inset:0;align-items:center;justify-content:center;background:rgba(0,0,0,0.35);z-index:9999">
        <div style="background:#fff;padding:16px;border-radius:8px;max-width:420px;width:100%;box-shadow:0 8px 30px rgba(0,0,0,0.25)">
            <h3 style="margin:0 0 8px 0">Delete Table</h3>
            <p id="delete-message" style="margin:0 0 12px">Are you sure you want to delete this table? This will remove seat assignments.</p>
            <div style="display:flex;justify-content:flex-end;gap:8px">
                <button type="button" onclick="closeDeleteModal()" style="background:#efefef;border:none;padding:8px 12px;border-radius:6px">Cancel</button>
                <button type="button" id="confirm-delete-btn" style="background:#ef4444;color:#fff;border:none;padding:8px 12px;border-radius:6px">Delete</button>
            </div>
        </div>
    </div>

    <!-- Snackbar for undo -->
    <div id="undo-snackbar" role="status" aria-live="polite" style="position:fixed;right:16px;bottom:16px;display:none;background:#111;color:#fff;padding:10px 14px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.2);z-index:10000;">
        <span id="snack-text">Table deleted</span>
        <button id="snack-undo" style="margin-left:12px;background:transparent;border:1px solid rgba(255,255,255,0.12);color:#fff;padding:6px 8px;border-radius:6px;cursor:pointer">Undo</button>
    </div>

    @include('partials.seating-scripts')
</body>
</html>











{{-- @extends('layouts.app')

@section('title', 'Seating Arrangements for ' . $event->name)

@section('content')
    <h1 class="text-2xl font-semibold mb-4">Seating Arrangements for {{ $event->name }}</h1>

    <a href="{{ route('seating_arrangements.create', $event) }}" class="text-blue-500 mb-4 inline-block">Add Seating Arrangement</a>

    @if($seatingArrangements->isEmpty())
        <p>No seating arrangements available for this event.</p>
    @else
        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
            <thead>
                <tr class="text-left bg-gray-100">
                    <th class="px-4 py-2">Guest</th>
                    <th class="px-4 py-2">Seat Number</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($seatingArrangements as $arrangement)
                    <tr>
                        <td class="px-4 py-2">{{ $arrangement->guest->name }}</td>
                        <td class="px-4 py-2">{{ $arrangement->seat_number }}</td>
                        <td class="px-4 py-2">
                            <a href="{{ route('seating_arrangements.edit', $arrangement) }}" class="text-blue-500">Edit</a>
                            <form action="{{ route('seating_arrangements.destroy', $arrangement) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection --}}
