@extends('layouts.app', ['title' => 'Schedule Pickup'])

@section('content')
<h1 class="section-title">Schedule Pickup</h1>

<div class="stepper">
    <div class="step active">1. Type of Waste</div>
    <div class="step active">2. Weight/Quantity</div>
    <div class="step active">3. Location &amp; Time</div>
</div>

@if ($errors->any())
    <div class="error-list">
        <ul style="margin: 0; padding-left: 1rem;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('pickups.store') }}" method="POST" class="card">
    @csrf

    <div class="form-grid">
        <div class="field-group">
            <label for="waste_category_id">Waste Category</label>
            <select name="waste_category_id" id="waste_category_id" required>
                <option value="">Select a category</option>
                @foreach($wasteCategories as $category)
                    <option value="{{ $category->id }}" @selected(old('waste_category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="field-group">
            <label for="weight_kg">Weight (kg)</label>
            <input id="weight_kg" type="number" name="weight_kg" value="{{ old('weight_kg') }}" step="0.1" min="0.1" required>
        </div>

        <div class="field-group">
            <label for="scheduled_date">Pickup Date</label>
            <input id="scheduled_date" type="date" name="scheduled_date" value="{{ old('scheduled_date') }}" min="{{ $minDate }}" required>
        </div>

        <div class="field-group">
            <label for="scheduled_time">Pickup Time</label>
            <input id="scheduled_time" type="time" name="scheduled_time" value="{{ old('scheduled_time') }}" required>
        </div>

        <div class="field-group full">
            <label for="address">Address / Map Notes</label>
            <textarea name="address" id="address" rows="4" required>{{ old('address') }}</textarea>
        </div>
    </div>

    <div style="display: flex; gap: 0.7rem; margin-top: 1rem;">
        <button type="button" id="auto-detect-location" class="btn-secondary">Auto-detect Location</button>
        <button type="submit" class="btn-primary">Submit Pickup Request</button>
    </div>
</form>
@endsection
