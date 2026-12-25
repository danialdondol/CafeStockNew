{{--
    Page title, with an optional subtitle and optional action buttons.

    Usage:
        @include('partials.page-header', [
            'title'        => 'Ingredients',
            'subtitle'     => 'Everything currently in the pantry',
            'actionLabel'  => 'Add Ingredient',
            'actionUrl'    => route('ingredients.create'),
            'secondaryLabel' => 'Back',
            'secondaryUrl'   => route('ingredients.index'),
        ])

    For a button that submits a POST form, pass 'formAction' and 'formLabel'
    ('formClass' is optional).

    Only 'title' is required. The primary action is rendered last, so it sits
    on the right on a wide screen and underneath on a phone.
--}}
@php
    $subtitle = $subtitle ?? null;

    $actionLabel = $actionLabel ?? null;
    $actionUrl = $actionUrl ?? null;
    $actionClass = $actionClass ?? 'btn btn-primary';

    $secondaryLabel = $secondaryLabel ?? null;
    $secondaryUrl = $secondaryUrl ?? null;
    $secondaryClass = $secondaryClass ?? 'btn btn-outline-secondary';

    $formAction = $formAction ?? null;
    $formLabel = $formLabel ?? null;
    $formClass = $formClass ?? 'btn btn-primary';
@endphp
<div class="page-head">
    <div class="page-head__text">
        <h1 class="page-head__title">{{ $title }}</h1>

        @if ($subtitle)
            <p class="page-head__sub">{{ $subtitle }}</p>
        @endif
    </div>

    @if ($actionLabel || $secondaryLabel || $formAction)
        <div class="page-head__actions">
            @if ($secondaryLabel && $secondaryUrl)
                <a href="{{ $secondaryUrl }}" class="{{ $secondaryClass }}">{{ $secondaryLabel }}</a>
            @endif

            @if ($actionLabel && $actionUrl)
                <a href="{{ $actionUrl }}" class="{{ $actionClass }}">{{ $actionLabel }}</a>
            @endif

            @if ($formAction && $formLabel)
                <form method="POST" action="{{ $formAction }}" class="m-0">
                    @csrf
                    <button type="submit" class="{{ $formClass }}">{{ $formLabel }}</button>
                </form>
            @endif
        </div>
    @endif
</div>