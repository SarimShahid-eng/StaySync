@extends('layouts.app')

@section('page-title')
    <span>iCal</span> Sources
@endsection

@section('top-actions')
    <a href="{{ route('sources.create') }}" class="btn btn-primary btn-sm">+ Add Source</a>
@endsection

@section('content')

@if($sources->isEmpty())
    <div style="text-align:center;padding:80px 20px;">
        <div style="font-size:3rem;margin-bottom:16px;">🔗</div>
        <div style="font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--text);margin-bottom:8px;">No sources added yet</div>
        <div style="color:var(--text-muted);margin-bottom:24px;">Connect your Airbnb, VRBO, or Booking.com iCal feeds.</div>
        <a href="{{ route('sources.create') }}" class="btn btn-primary">Add First Source</a>
    </div>
@else

<div class="card">
    <table>
        <thead>
            <tr>
                <th></th>
                <th>Name / Unit</th>
                <th>Platform</th>
                <th>Reservations</th>
                <th>Last Synced</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sources as $source)
                <tr>
                    <td style="width:40px;">
                        <span class="color-swatch" style="background:{{ $source->color }};width:16px;height:16px;"></span>
                    </td>
                    <td>
                        <div style="font-weight:500;color:var(--text);">{{ $source->name }}</div>
                        <div style="font-size:0.75rem;color:var(--text-muted);">{{ $source->unit_name }}</div>
                    </td>
                    <td>
                        <div class="platform-badge platform-{{ $source->platform }}">
                            {{ $source->platform_icon }} {{ $source->platform_label }}
                        </div>
                    </td>
                    <td>
                        <span style="font-weight:600;color:var(--gold);">{{ $source->events_count }}</span>
                        <span style="color:var(--text-muted);font-size:0.82rem;"> upcoming</span>
                    </td>
                    <td>
                        @if($source->last_synced_at)
                            @php
                                $hoursAgo = $source->last_synced_at->diffInHours(now());
                                $dotClass = $hoursAgo < 2 ? '' : ($hoursAgo < 24 ? 'stale' : 'never');
                            @endphp
                            <span class="sync-dot {{ $dotClass }}"></span>
                            <span style="font-size:0.82rem;color:var(--text-dim);">{{ $source->last_synced_at->diffForHumans() }}</span>
                        @else
                            <span class="sync-dot never"></span>
                            <span style="font-size:0.82rem;color:var(--text-muted);">Never synced</span>
                        @endif
                    </td>
                    <td>
                        @if($source->is_active)
                            <span style="color:var(--success);font-size:0.82rem;">● Active</span>
                        @else
                            <span style="color:var(--text-muted);font-size:0.82rem;">● Paused</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            <form method="POST" action="{{ route('sources.sync', $source) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-ghost btn-sm" title="Sync now">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                                    Sync
                                </button>
                            </form>
                            <a href="{{ route('sources.edit', $source) }}" class="btn btn-ghost btn-sm">Edit</a>
                            <form method="POST" action="{{ route('sources.destroy', $source) }}" onsubmit="return confirm('Remove this source and all its cached events?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div style="margin-top:16px;display:flex;justify-content:flex-end;">
    <form method="POST" action="{{ route('sources.sync-all') }}">
        @csrf
        <button type="submit" class="btn btn-gold">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
            Sync All Sources Now
        </button>
    </form>
</div>
@endif
@endsection
