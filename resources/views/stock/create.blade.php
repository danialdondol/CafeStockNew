@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Record stock</div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('stock.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="ingredient_id" class="form-label">Ingredient</label>
                            <select name="ingredient_id" id="ingredient_id" class="form-select @error('ingredient_id') is-invalid @enderror">
                                <option value="">Choose an ingredient</option>
                                @foreach ($ingredients as $ingredient)
                                    <option value="{{ $ingredient->id }}"
                                        {{ old('ingredient_id', $selected) == $ingredient->id ? 'selected' : '' }}>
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
                            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror">
                                <option value="">Choose In or Out</option>
                                <option value="In" {{ old('type') == 'In' ? 'selected' : '' }}>In (stock coming in)</option>
                                <option value="Out" {{ old('type') == 'Out' ? 'selected' : '' }}>Out (stock going out)</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount</label>
                            <input type="number" step="0.01" name="amount" id="amount"
                                   value="{{ old('amount') }}"
                                   class="form-control @error('amount') is-invalid @enderror">
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="reason" class="form-label">Reason</label>
                            <select name="reason" id="reason" class="form-select @error('reason') is-invalid @enderror">
                                <option value="">Choose a reason</option>
                                <option value="delivery_received" {{ old('reason') == 'delivery_received' ? 'selected' : '' }}>Delivery received (In)</option>
                                <option value="used_in_kitchen" {{ old('reason') == 'used_in_kitchen' ? 'selected' : '' }}>Used in kitchen (Out)</option>
                                <option value="wasted_or_expired" {{ old('reason') == 'wasted_or_expired' ? 'selected' : '' }}>Wasted or expired (Out)</option>
                            </select>
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Save stock record</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection