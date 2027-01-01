{{--
    Flash messages.
    Rendered from the 'success' and 'error' keys the controllers flash.
    Usage: @include('partials.flash')
--}}
@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-transition
         class="alert alert-success alert-dismissible" role="status">
        {{ session('success') }}
        <button type="button" class="btn-close" @click="show = false" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-show="show" x-transition
         class="alert alert-danger alert-dismissible" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" @click="show = false" aria-label="Close"></button>
    </div>
@endif