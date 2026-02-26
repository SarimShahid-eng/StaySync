@extends('layouts.app')

@section('page-title')
    Edit <span>{{ $source->name }}</span>
@endsection

@section('content')

<div style="max-width: 620px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">Edit Source</div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('sources.update', $source) }}">
                @csrf @method('PUT')

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                    <div class="form-group">
                        <label>Display Name</label>
                        <input type="text" name="name" value="{{ old('name', $source->name) }}" required>
                        @error('name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Unit / Property Name</label>
                        <input type="text" name="unit_name" value="{{ old('unit_name', $source->unit_name) }}" required>
                        @error('unit_name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
                    <div class="form-group">
                        <label>Platform</label>
                        <select name="platform" required>
                            @foreach(['airbnb' => '🏠 Airbnb', 'vrbo' => '🏡 VRBO', 'booking' => '🏨 Booking.com', 'other' => '📅 Other'] as $val => $label)
                                <option value="{{ $val }}" {{ old('platform', $source->platform) === $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('platform') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Calendar Color</label>
                        <input type="color" name="color" value="{{ old('color', $source->color) }}">
                        @error('color') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>iCal URL</label>
                    <input type="url" name="ical_url" value="{{ old('ical_url', $source->ical_url) }}" required>
                    @error('ical_url') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;text-transform:none;letter-spacing:0;">
                        <input type="checkbox" name="is_active" value="1"
                               {{ $source->is_active ? 'checked' : '' }}
                               style="width:auto;cursor:pointer;">
                        <span style="font-size:0.88rem;">Active (uncheck to pause syncing)</span>
                    </label>
                </div>

                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('sources.index') }}" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
