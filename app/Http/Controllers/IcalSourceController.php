<?php

namespace App\Http\Controllers;

use App\Models\IcalSource;
use App\Services\IcalParserService;
use Illuminate\Http\Request;

class IcalSourceController extends Controller
{
    public function __construct(private IcalParserService $parser) {}

    public function index()
    {
        $sources = IcalSource::withCount('events')->latest()->get();
        return view('sources.index', compact('sources'));
    }

    public function create()
    {
        return view('sources.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'platform'  => 'required|in:airbnb,vrbo,booking,other',
            'unit_name' => 'required|string|max:100',
            'ical_url'  => 'required|url',
            'color'     => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        $source = IcalSource::create($data);

        // Immediately sync
        $result = $this->parser->sync($source);

        $msg = $result['success']
            ? "Source added and synced — {$result['count']} reservations imported."
            : "Source saved but sync failed: {$result['error']}";

        return redirect()->route('sources.index')
            ->with($result['success'] ? 'success' : 'warning', $msg);
    }

    public function edit(IcalSource $source)
    {
        return view('sources.edit', compact('source'));
    }

    public function update(Request $request, IcalSource $source)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'platform'  => 'required|in:airbnb,vrbo,booking,other',
            'unit_name' => 'required|string|max:100',
            'ical_url'  => 'required|url',
            'color'     => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'is_active' => 'sometimes|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        $source->update($data);

        return redirect()->route('sources.index')->with('success', 'Source updated.');
    }

    public function destroy(IcalSource $source)
    {
        $source->delete();
        return redirect()->route('sources.index')->with('success', 'Source removed.');
    }

    public function sync(IcalSource $source)
    {
        $result = $this->parser->sync($source);

        if (request()->expectsJson()) {
            return response()->json($result);
        }

        $msg = $result['success']
            ? "Synced {$result['count']} reservations."
            : "Sync failed: {$result['error']}";

        return back()->with($result['success'] ? 'success' : 'danger', $msg);
    }

    public function syncAll()
    {
        $results = $this->parser->syncAll();
        $total   = array_sum(array_column(array_filter($results, fn($r) => $r['success']), 'count'));

        return back()->with('success', "All sources synced — {$total} total reservations.");
    }
}
