@extends('layouts.app')

@section('page-title')
    @isset($source)
        Edit <span>{{ $source->name }}</span>
    @else
        Add <span>iCal Source</span>
    @endisset
@endsection

@section('content')

<div style="max-width: 620px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                @isset($source) Edit Source @else Connect a New Calendar @endisset
            </div>
        </div>
        <div class="card-body">
            <form method="POST"
                  action="{{ isset($source) ? route('sources.update', $source) : route('sources.store') }}">
                @csrf
                @isset($source) @method('PUT') @endisset

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                    <div class="form-group">
                        <label>Display Name</label>
                        <input type="text" name="name"
                               value="{{ old('name', $source->name ?? '') }}"
                               placeholder="e.g. Beach House – Airbnb" required>
                        @error('name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Unit / Property Name</label>
                        <input type="text" name="unit_name"
                               value="{{ old('unit_name', $source->unit_name ?? '') }}"
                               placeholder="e.g. Beach House" required>
                        @error('unit_name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
                    <div class="form-group">
                        <label>Platform</label>
                        <select name="platform" required>
                            @foreach(['airbnb' => '🏠 Airbnb', 'vrbo' => '🏡 VRBO', 'booking' => '🏨 Booking.com', 'other' => '📅 Other'] as $val => $label)
                                <option value="{{ $val }}"
                                    {{ old('platform', $source->platform ?? '') === $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('platform') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Calendar Color</label>
                        <input type="color" name="color"
                               value="{{ old('color', $source->color ?? '#2dd4bf') }}">
                        @error('color') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>iCal URL</label>
                    <input type="url" name="ical_url"
                           value="{{ old('ical_url', $source->ical_url ?? '') }}"
                           placeholder="https://www.airbnb.com/calendar/ical/XXXXX.ics" required>
                    <div style="font-size:0.75rem;color:var(--text-muted);margin-top:6px;">
                        Find this in your platform settings → Calendar → Export / Share iCal link.
                    </div>
                    @error('ical_url') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                @isset($source)
                    <div class="form-group">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                            <input type="checkbox" name="is_active" value="1"
                                   {{ $source->is_active ? 'checked' : '' }}
                                   style="width:auto;cursor:pointer;">
                            Active (uncheck to pause syncing)
                        </label>
                    </div>
                @endisset

                {{-- Platform How-To --}}
                <div style="background:var(--bg-raised);border:1px solid var(--border);border-radius:8px;padding:16px;margin-bottom:24px;font-size:0.82rem;color:var(--text-muted);">
                    <div style="font-weight:600;color:var(--text-dim);margin-bottom:8px;">📍 How to find your iCal URL:</div>
                    <div style="margin-bottom:4px;"><strong style="color:var(--airbnb);">Airbnb:</strong> Menu → Calendar → Availability Settings → Export Calendar</div>
                    <div style="margin-bottom:4px;"><strong style="color:#5dade2;">VRBO:</strong> Dashboard → Calendar → Import/Export → Export VRBO Calendar</div>
                    <div><strong style="color:#4a90d9;">Booking.com:</strong> Extranet → Calendar → Sync Calendar → iCal Export Link</div>
                </div>

                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn btn-primary">
                        @isset($source) Save Changes @else Add & Sync Source @endisset
                    </button>
                    <a href="{{ route('sources.index') }}" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
