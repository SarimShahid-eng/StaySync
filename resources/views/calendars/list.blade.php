@extends('layouts.app')

@section('page-title')
    <span>Upcoming</span> Bookings
@endsection

@section('top-actions')
    <a href="{{ route('calendar.index') }}" class="btn btn-ghost btn-sm">← Calendar View</a>
@endsection

@section('content')

    @if ($events->isEmpty())
        <div style="text-align:center; padding: 80px 20px;">
            <div style="font-size: 3rem; margin-bottom: 16px;">🎉</div>
            <div style="font-family:'Playfair Display',serif; font-size:1.4rem; color:var(--text); margin-bottom:8px;">No
                upcoming bookings</div>
            <div style="color:var(--text-muted);">Future reservations will appear here once synced.</div>
        </div>
    @else
        @if (count($overlaps))
            <div class="alert alert-danger">
                ⚠ <strong>{{ count($overlaps) }} bookings</strong> have overlapping dates for the same unit — review
                immediately!
            </div>
        @endif

        {{-- Group by unit --}}
        @php
            $byUnit = $events->groupBy(fn($e) => $e->source->unit_name);
        @endphp

        @foreach ($byUnit as $unit => $unitEvents)
            <div class="card" style="margin-bottom: 24px;">
                <div class="card-header">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="font-family:'Playfair Display',serif; font-size:1.05rem; color:var(--text);">
                            {{ $unit }}</div>
                        <span style="font-size:0.78rem; color:var(--text-muted);">{{ $unitEvents->count() }}
                            reservation{{ $unitEvents->count() > 1 ? 's' : '' }}</span>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Guest</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Nights</th>
                            <th>Platform</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($unitEvents->sortBy('start_date') as $event)
                            @php $isOverlap = in_array($event->id, $overlaps); @endphp
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:8px;">
                                        <div
                                            style="width:32px;height:32px;border-radius:50%;background:{{ $event->source->color }}33;border:2px solid {{ $event->source->color }};display:flex;align-items:center;justify-content:center;font-size:0.78rem;font-weight:600;color:{{ $event->source->color }};">
                                            {{ strtoupper(substr($event->guest_name ?: 'G', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight:500;color:var(--text);">
                                                {{ $event->guest_name ?: 'Guest' }}</div>
                                            @if ($isOverlap)
                                                <span class="overlap-badge">Overlap!</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight:500;color:var(--text);">
                                        {{ $event->start_date->format('D, M j') }}</div>
                                    <div style="font-size:0.75rem;color:var(--text-muted);">
                                        {{ $event->start_date->format('Y') }}</div>
                                </td>
                                <td>
                                    <div style="font-weight:500;color:var(--text);">
                                        {{ $event->end_date->format('D, M j') }}</div>
                                    <div style="font-size:0.75rem;color:var(--text-muted);">
                                        {{ $event->end_date->format('Y') }}</div>
                                </td>
                                <td>
                                    <span
                                        style="background:var(--bg-raised);padding:4px 10px;border-radius:20px;font-size:0.82rem;font-weight:600;color:var(--gold);">
                                        {{ $event->nights }}
                                    </span>
                                </td>
                                <td>
                                    <div class="platform-badge platform-{{ $event->source->platform }}">
                                        {{ $event->source->platform_icon }} {{ $event->source->platform_label }}
                                    </div>
                                    <div style="font-size:0.72rem;color:var(--text-muted);margin-top:3px;">
                                        {{ $event->source->name }}</div>
                                </td>
                                <td>
                                    @php
                                        $today = now()->toDateString();
                                        $status = 'upcoming';
                                        $statusColor = 'var(--text-muted)';
                                        if (
                                            $event->start_date->toDateString() <= $today &&
                                            $event->end_date->toDateString() > $today
                                        ) {
                                            $status = 'Active';
                                            $statusColor = 'var(--success)';
                                        } elseif ($event->start_date->toDateString() > $today) {
                                            $status = 'Upcoming';
                                            $statusColor = 'var(--teal)';
                                        }
                                    @endphp
                                    <span style="color:{{ $statusColor }};font-size:0.82rem;font-weight:500;">
                                        ● {{ $status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    @endif
@endsection
