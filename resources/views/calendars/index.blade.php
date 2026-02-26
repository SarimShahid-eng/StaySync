@extends('layouts.app')

@section('page-title')
    <span>{{ $startOfMonth->format('F') }}</span> {{ $startOfMonth->format('Y') }} — Calendar
@endsection

@section('top-actions')
    @php
        $prevMonth = $month - 1 < 1  ? 12 : $month - 1;
        $prevYear  = $month - 1 < 1  ? $year - 1 : $year;
        $nextMonth = $month + 1 > 12 ? 1  : $month + 1;
        $nextYear  = $month + 1 > 12 ? $year + 1 : $year;
    @endphp
    <a href="{{ route('calendar.index', ['month' => $prevMonth, 'year' => $prevYear]) }}" class="btn btn-ghost btn-sm">← Prev</a>
    <a href="{{ route('calendar.index') }}" class="btn btn-ghost btn-sm">Today</a>
    <a href="{{ route('calendar.index', ['month' => $nextMonth, 'year' => $nextYear]) }}" class="btn btn-ghost btn-sm">Next →</a>
@endsection

@section('content')

@if($sources->isEmpty())
    <div style="text-align:center; padding:80px 20px;">
        <div style="font-size:3rem; margin-bottom:16px;">📅</div>
        <div style="font-family:'Playfair Display',serif; font-size:1.4rem; color:var(--text); margin-bottom:8px;">No calendar sources yet</div>
        <div style="color:var(--text-muted); margin-bottom:24px;">Add your first iCal source to start syncing bookings.</div>
        <a href="{{ route('sources.create') }}" class="btn btn-primary">Add iCal Source</a>
    </div>
@else

{{-- ── LEGEND ─────────────────────────────────────────────── --}}
<div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:24px; align-items:center;">
    <span style="font-size:0.75rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.1em;">Sources:</span>
    @foreach($sources as $source)
        <div style="display:flex; align-items:center; gap:6px; padding:5px 12px; background:var(--bg-card); border:1px solid var(--border); border-radius:20px; font-size:0.78rem;">
            <span style="width:10px;height:10px;border-radius:50%;background:{{ $source->color }};flex-shrink:0;"></span>
            <span style="color:var(--text);">{{ $source->unit_name }}</span>
            <span style="color:var(--text-muted);">— {{ $source->platform_label }}</span>
        </div>
    @endforeach

    @if(count($overlaps))
        <div style="display:flex; align-items:center; gap:6px; padding:5px 12px; background:rgba(248,113,113,0.1); border:1px solid rgba(248,113,113,0.3); border-radius:20px; font-size:0.78rem; color:var(--danger);">
            ⚠ {{ count($overlaps) }} overlap{{ count($overlaps) > 1 ? 's' : '' }} detected
        </div>
    @endif
</div>

{{-- ── CALENDAR GRID ───────────────────────────────────────── --}}
<div class="cal-wrap">

    {{-- Day headers --}}
    <div class="cal-grid cal-header-row">
        @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $d)
            <div class="cal-header-cell">{{ $d }}</div>
        @endforeach
    </div>

    {{-- Weeks --}}
    @foreach($weeks as $weekIndex => $week)
        <div class="cal-week" style="position:relative;">

            {{-- ── Day cells (background) ── --}}
            <div class="cal-grid">
                @foreach($week as $day)
                    <div class="cal-day
                        {{ !$day['isCurrentMonth'] ? 'other-month' : '' }}
                        {{ $day['isToday'] ? 'is-today' : '' }}">
                        <span class="day-num">{{ $day['date']->day }}</span>
                    </div>
                @endforeach
            </div>

            {{-- ── Event bars overlay ── --}}
            {{--
                For each event visible this week, we render a positioned bar
                spanning from its start column to its end column (or week boundary).
                We stack multiple events using top offset per "row".
            --}}
            @php
                // Collect events that appear in this week
                // We need to figure out which column (0-6) each event starts/ends on

                $weekStart = $week[0]['date'];
                $weekEnd   = $week[6]['date'];

                // Build list of event segments for this week
                $segments = [];
                $seenIds  = []; // track events already added to avoid duplicates

                foreach ($week as $colIndex => $day) {
                    foreach ($day['events'] as $event) {
                        if (in_array($event->id, $seenIds)) continue;
                        $seenIds[] = $event->id;

                        // Determine start col and end col within this week
                        $evStart = $event->start_date->lt($weekStart) ? $weekStart->copy() : $event->start_date->copy();
                        $evEnd   = $event->end_date->gt($weekEnd)     ? $weekEnd->copy()->addDay() : $event->end_date->copy();

                        $startCol = $evStart->dayOfWeek; // 0=Sun .. 6=Sat
                        $endCol   = min($evEnd->dayOfWeek === 0 ? 7 : $evEnd->dayOfWeek, 7);

                        // If event ends exactly on Sunday (next week start), span to col 7
                        if ($event->end_date->gt($weekEnd)) {
                            $endCol = 7;
                        }

                        $span = max(1, $endCol - $startCol);

                        $isStart   = $event->start_date->gte($weekStart) && $event->start_date->lte($weekEnd);
                        $isEnd     = $event->end_date->gt($weekStart) && $event->end_date->lte($weekEnd->copy()->addDay());
                        $isOverlap = in_array($event->id, $overlaps);

                        $segments[] = [
                            'event'     => $event,
                            'startCol'  => $startCol,
                            'span'      => $span,
                            'isStart'   => $isStart,
                            'isEnd'     => $isEnd,
                            'isOverlap' => $isOverlap,
                        ];
                    }
                }

                // Sort by start col so rows are assigned consistently
                usort($segments, fn($a, $b) => $a['startCol'] - $b['startCol']);

                // Assign row slots (so multiple events on same days don't overlap)
                $rowSlots = []; // rowSlots[$row] = last endCol used
                foreach ($segments as &$seg) {
                    $row = 0;
                    while (true) {
                        if (!isset($rowSlots[$row]) || $rowSlots[$row] <= $seg['startCol']) {
                            $rowSlots[$row] = $seg['startCol'] + $seg['span'];
                            break;
                        }
                        $row++;
                    }
                    $seg['row'] = $row;
                }
                unset($seg);
            @endphp

            @foreach($segments as $seg)
                @php
                    $event     = $seg['event'];
                    $color     = $event->source->color;
                    $leftPct   = ($seg['startCol'] / 7) * 100;
                    $widthPct  = ($seg['span'] / 7) * 100;
                    $topOffset = 36 + ($seg['row'] * 28); // 36px below day number row
                    $padLeft   = $seg['isStart'] ? '10px' : '0px';
                    $padRight  = $seg['isEnd']   ? '10px' : '0px';
                    $borderRadius = ($seg['isStart'] && $seg['isEnd']) ? '20px'
                                  : ($seg['isStart'] ? '20px 0 0 20px'
                                  : ($seg['isEnd']   ? '0 20px 20px 0' : '0'));
                @endphp
                <div class="event-bar {{ $seg['isOverlap'] ? 'event-bar--overlap' : '' }}"
                     style="
                        left: calc({{ $leftPct }}% + {{ $seg['isStart'] ? '6px' : '0px' }});
                        width: calc({{ $widthPct }}% - {{ $seg['isStart'] ? '6px' : '0px' }} - {{ $seg['isEnd'] ? '6px' : '0px' }});
                        top: {{ $topOffset }}px;
                        background: {{ $seg['isOverlap'] ? 'rgba(248,113,113,0.25)' : $color . '33' }};
                        border-left:  {{ $seg['isStart'] ? "3px solid {$color}" : 'none' }};
                        border-right: {{ $seg['isEnd']   ? "1px solid {$color}44" : 'none' }};
                        border-top:    1px solid {{ $seg['isOverlap'] ? 'rgba(248,113,113,0.5)' : $color . '55' }};
                        border-bottom: 1px solid {{ $seg['isOverlap'] ? 'rgba(248,113,113,0.5)' : $color . '55' }};
                        border-radius: {{ $borderRadius }};
                     "
                     title="{{ $event->guest_name }} | {{ $event->source->unit_name }} ({{ $event->source->platform_label }}) | {{ $event->start_date->format('M j') }}–{{ $event->end_date->format('M j') }}">

                    @if($seg['isStart'])
                        <span class="bar-dot" style="background:{{ $seg['isOverlap'] ? 'var(--danger)' : $color }};"></span>
                        <span class="bar-name" style="color: {{ $seg['isOverlap'] ? 'var(--danger)' : 'var(--text)' }};">
                            {{ $event->guest_name }}
                        </span>
                        @if($seg['isOverlap'])
                            <span class="bar-overlap-icon">⚠</span>
                        @endif
                    @endif
                </div>
            @endforeach

        </div>{{-- .cal-week --}}
    @endforeach

</div>{{-- .cal-wrap --}}

@endif
@endsection

@section('scripts')
<style>
/* ── CALENDAR SHELL ─────────────────────────────────────── */
.cal-wrap {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
}

.cal-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
}

/* ── HEADER ROW ─────────────────────────────────────────── */
.cal-header-row {
    background: var(--bg-raised);
    border-bottom: 1px solid var(--border);
}

.cal-header-cell {
    padding: 12px 0;
    text-align: center;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: var(--text-muted);
}

/* ── WEEK ROW ───────────────────────────────────────────── */
.cal-week {
    border-bottom: 1px solid var(--border);
    /* Height must accommodate day cells + event bars */
    min-height: 110px;
}
.cal-week:last-child { border-bottom: none; }

/* ── DAY CELLS ──────────────────────────────────────────── */
.cal-day {
    min-height: 110px;
    padding: 8px 10px;
    border-right: 1px solid var(--border);
    position: relative;
    transition: background 0.12s;
}
.cal-day:last-child { border-right: none; }
.cal-day:hover { background: var(--bg-raised); }

.cal-day.other-month { opacity: 0.28; }

.day-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 26px;
    height: 26px;
    font-size: 0.82rem;
    color: var(--text-dim);
    border-radius: 50%;
    font-weight: 400;
}

.cal-day.is-today .day-num {
    background: var(--teal);
    color: #0d1117;
    font-weight: 700;
    box-shadow: 0 0 10px rgba(45,212,191,0.4);
}

/* ── EVENT BARS ─────────────────────────────────────────── */
.event-bar {
    position: absolute;
    height: 22px;
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 0 8px;
    cursor: default;
    transition: filter 0.12s, transform 0.12s;
    z-index: 2;
    overflow: hidden;
    white-space: nowrap;
}

.event-bar:hover {
    filter: brightness(1.4);
    transform: scaleY(1.05);
    z-index: 10;
}

.event-bar--overlap {
    animation: pulse-overlap 2s ease-in-out infinite;
}

@keyframes pulse-overlap {
    0%, 100% { opacity: 1; }
    50%       { opacity: 0.7; }
}

.bar-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    flex-shrink: 0;
}

.bar-name {
    font-size: 0.72rem;
    font-weight: 600;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    letter-spacing: 0.01em;
}

.bar-overlap-icon {
    font-size: 0.68rem;
    color: var(--danger);
    flex-shrink: 0;
}

/* ── RESPONSIVE ─────────────────────────────────────────── */
@media (max-width: 640px) {
    .bar-name { display: none; }
    .event-bar { padding: 0 4px; }
    .cal-day { min-height: 80px; }
}
</style>
@endsection
