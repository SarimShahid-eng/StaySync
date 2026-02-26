<?php

namespace App\Http\Controllers;

use App\Models\CachedEvent;
use App\Models\IcalSource;
use App\Services\IcalParserService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function __construct(private IcalParserService $parser) {}

    public function index(Request $request)
    {
        $month = $request->integer('month', now()->month);
        $year  = $request->integer('year', now()->year);

        if ($month < 1)  { $month = 12; $year--; }
        if ($month > 12) { $month = 1;  $year++; }

        $startOfMonth = Carbon::create($year, $month, 1);
        $endOfMonth   = $startOfMonth->copy()->endOfMonth();

        $calStart = $startOfMonth->copy()->startOfWeek(Carbon::SUNDAY);
        $calEnd   = $endOfMonth->copy()->endOfWeek(Carbon::SATURDAY);

        $sources = IcalSource::where('is_active', true)->get();

        $events = CachedEvent::with('source')
            ->whereHas('source', fn($q) => $q->where('is_active', true))
            ->where('start_date', '<=', $calEnd->toDateString())
            ->where('end_date',   '>=', $calStart->toDateString())
            ->orderBy('start_date')
            ->get();

        // Build date → events map
        // For same-day events (0 nights), treat as 1-day so they still appear
        $eventsByDate = [];
        foreach ($events as $event) {
            $cursor = $event->start_date->copy();

            // If start == end (0-night event), show on start date at minimum
            $endMark = $event->end_date->gt($event->start_date)
                ? $event->end_date->copy()
                : $event->start_date->copy()->addDay();

            while ($cursor->lt($endMark)) {
                $key = $cursor->toDateString();
                $eventsByDate[$key][] = $event;
                $cursor->addDay();
            }
        }

        // Build calendar weeks
        $weeks  = [];
        $cursor = $calStart->copy();
        while ($cursor->lte($calEnd)) {
            $week = [];
            for ($d = 0; $d < 7; $d++) {
                $dateStr = $cursor->toDateString();
                $week[] = [
                    'date'           => $cursor->copy(),
                    'isCurrentMonth' => $cursor->month === $month,
                    'isToday'        => $cursor->isToday(),
                    'events'         => $eventsByDate[$dateStr] ?? [],
                ];
                $cursor->addDay();
            }
            $weeks[] = $week;
        }

        $overlaps = $this->detectOverlaps($events);

        return view('calendars.index', compact(
            'weeks', 'month', 'year', 'startOfMonth', 'sources', 'events', 'overlaps'
        ));
    }

    public function list(Request $request)
    {
        $sources = IcalSource::where('is_active', true)->pluck('id');

        $events = CachedEvent::with('source')
            ->whereIn('ical_source_id', $sources)
            ->where('end_date', '>=', now()->toDateString())
            ->orderBy('start_date')
            ->get();

        $overlaps = $this->detectOverlaps($events);

        return view('calendars.list', compact('events', 'overlaps'));
    }

    private function detectOverlaps($events): array
    {
        $overlappingIds = [];
        $list = $events->values()->all();

        for ($i = 0; $i < count($list); $i++) {
            for ($j = $i + 1; $j < count($list); $j++) {
                $a = $list[$i];
                $b = $list[$j];

                if ($a->source->unit_name !== $b->source->unit_name) continue;

                // Treat same-day events as 1 day for overlap detection
                $aEnd = $a->end_date->gt($a->start_date) ? $a->end_date : $a->start_date->copy()->addDay();
                $bEnd = $b->end_date->gt($b->start_date) ? $b->end_date : $b->start_date->copy()->addDay();

                if ($a->start_date->lt($bEnd) && $aEnd->gt($b->start_date)) {
                    $overlappingIds[] = $a->id;
                    $overlappingIds[] = $b->id;
                }
            }
        }

        return array_unique($overlappingIds);
    }
}
