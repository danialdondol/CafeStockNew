@extends('layouts.app')

@section('content')
<div class="container">

    <h1 class="h3 mb-3">Record stock</h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('stock-records.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="ingredient_id" class="form-label">Ingredient</label>
                    <select id="ingredient_id" name="ingredient_id"
                            class="form-select @error('ingredient_id') is-invalid @enderror" required autofocus>
                        <option value="">Choose an ingredient</option>
                        @foreach ($ingredients as $ingredient)
                            <option value="{{ $ingredient->id }}"
                                {{ (string) old('ingredient_id', $selected) === (string) $ingredient->id ? 'selected' : '' }}>
                                {{ $ingredient->name }} ({{ $ingredient->quantity + 0 }} {{ $ingredient->unit }} in stock)
                            </option>
                        @endforeach
                    </select>
                    @error('ingredient_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="type" class="form-label">Type</label>
                    <select id="type" name="type"
                            class="form-select @error('type') is-invalid @enderror" required>
                        <option value="">Choose In or Out</option>
                        <option value="In" {{ old('type') === 'In' ? 'selected' : '' }}>In (stock received)</option>
                        <option value="Out" {{ old('type') === 'Out' ? 'selected' : '' }}>Out (stock used or lost)</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input id="amount" name="amount" type="number" step="0.01" min="0.01"
                           class="form-control @error('amount') is-invalid @enderror"
                           value="{{ old('amount') }}" required>
                    @error('amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="reason" class="form-label">Reason</label>
                    <select id="reason" name="reason"
                            class="form-select @error('reason') is-invalid @enderror" required>
                        <option value="">Choose a reason</option>
                        <option value="delivery_received" {{ old('reason') === 'delivery_received' ? 'selected' : '' }}>Delivery received (for In)</option>
                        <option value="used_in_kitchen" {{ old('reason') === 'used_in_kitchen' ? 'selected' : '' }}>Used in kitchen (for Out)</option>
                        <option value="wasted_or_expired" {{ old('reason') === 'wasted_or_expired' ? 'selected' : '' }}>Wasted or expired (for Out)</option>
                    </select>
                    @error('reason')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="recorded_at" class="form-label">Date and time</label>
                    <input id="recorded_at" name="recorded_at" type="datetime-local"
                           class="form-control @error('recorded_at') is-invalid @enderror"
                           value="{{ old('recorded_at', now()->format('Y-m-d\TH:i')) }}" required>
                    @error('recorded_at')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary">Save record</button>
                <a href="{{ route('stock-records.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>

</div>
@endsection