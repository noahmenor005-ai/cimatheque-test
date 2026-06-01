@extends('layouts.app')

@section('title', $screening->exists ? 'Modifier séance' : 'Planifier séance')

@section('content')
@php
    $roomPlans = $rooms->mapWithKeys(fn ($room) => [
        $room->id => [
            'name' => $room->name,
            'seat_count' => $room->seat_count,
            'seats' => $room->seatLabels(),
        ],
    ]);
    $reservedSeats = $screening->exists ? $screening->reservedSeats() : [];
@endphp
<div class="mx-auto max-w-2xl glass rounded-lg p-6">
    <h1 class="mb-6 text-3xl font-black">{{ $screening->exists ? 'Modifier séance' : 'Planifier séance' }}</h1>
    <form method="POST" action="{{ $screening->exists ? route('screenings.update', $screening) : route('screenings.store') }}" class="grid gap-4 md:grid-cols-2">
        @csrf
        @if($screening->exists) @method('PUT') @endif
        <select class="input" name="movie_id" required>
            @foreach($movies as $movie)
                <option value="{{ $movie->id }}" @selected(old('movie_id', $screening->movie_id) == $movie->id)>{{ $movie->title }}</option>
            @endforeach
        </select>
        <select class="input" name="room_id" required>
            @foreach($rooms as $room)
                <option value="{{ $room->id }}" @selected(old('room_id', $screening->room_id) == $room->id)>{{ $room->name }}</option>
            @endforeach
        </select>
        <div class="md:col-span-2 rounded-lg border border-white/10 bg-white/5 p-4">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="text-sm font-bold text-slate-300">Plan de la seance</p>
                    <p class="text-xs text-slate-500"><span data-room-name></span> - <span data-seat-count>0</span> sieges</p>
                </div>
                @if($screening->exists)
                    <span class="rounded border border-rose-400/30 px-2 py-1 text-xs text-rose-200">
                        {{ count($reservedSeats) }} reserve(s)
                    </span>
                @endif
            </div>
            <div class="mb-4 rounded bg-white/10 py-2 text-center text-xs font-bold uppercase tracking-widest text-slate-300">Ecran</div>
            <div data-seat-plan class="grid grid-cols-5 gap-2 sm:grid-cols-10"></div>
            <div class="mt-3 flex flex-wrap gap-3 text-xs text-slate-400">
                <span class="inline-flex items-center gap-2"><span class="h-3 w-3 rounded bg-emerald-400"></span> Disponible</span>
                <span class="inline-flex items-center gap-2"><span class="h-3 w-3 rounded bg-rose-400"></span> Reserve</span>
            </div>
        </div>
        <input class="input" name="starts_at" type="datetime-local" value="{{ old('starts_at', optional($screening->starts_at)->format('Y-m-d\TH:i')) }}" required>
        <input class="input" name="base_price" type="number" step="0.01" placeholder="Prix" value="{{ old('base_price', $screening->base_price) }}" required>
        <select class="input md:col-span-2" name="status" required>
            @foreach(['scheduled', 'open', 'sold_out', 'cancelled', 'finished'] as $status)
                <option value="{{ $status }}" @selected(old('status', $screening->status ?? 'scheduled') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <button class="btn-primary md:col-span-2">Enregistrer</button>
    </form>
</div>

<script>
    const roomPlans = @json($roomPlans);
    const reservedSeats = new Set(@json($reservedSeats));
    const roomSelect = document.querySelector('select[name="room_id"]');
    const seatPlan = document.querySelector('[data-seat-plan]');
    const roomName = document.querySelector('[data-room-name]');
    const seatCount = document.querySelector('[data-seat-count]');

    function renderSeatPlan() {
        const plan = roomPlans[roomSelect.value];
        seatPlan.innerHTML = '';

        if (!plan) {
            roomName.textContent = '';
            seatCount.textContent = '0';
            return;
        }

        roomName.textContent = plan.name;
        seatCount.textContent = plan.seat_count;

        plan.seats.forEach((seat) => {
            const isReserved = reservedSeats.has(String(seat).toUpperCase());
            const element = document.createElement('span');
            element.textContent = seat;
            element.className = [
                'grid h-9 place-items-center rounded text-xs font-bold',
                isReserved ? 'bg-rose-500/80 text-white' : 'bg-emerald-500/80 text-slate-950',
            ].join(' ');
            seatPlan.appendChild(element);
        });
    }

    roomSelect.addEventListener('change', renderSeatPlan);
    renderSeatPlan();
</script>
@endsection
