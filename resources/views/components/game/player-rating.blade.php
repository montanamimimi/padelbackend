@if (!$rating)
    <div class="game__player {{ $position }}">
        <p class="x-small text-danger">-error-</p>
    </div>
@else
    @php
        $oldRating = $rating->old_rating ?? 1500;
        $newRating = $rating->new_rating ?? $oldRating;
        $difference = $newRating - $oldRating;
    @endphp

    <div class="game__player {{ $position }}">
        <p class="x-small">
            {{ $oldRating }}

            <span @class([
                'game__rating',
                'game__rating--green' => $difference > 0,
                'game__rating--red' => $difference < 0,
            ])>
                {{ $difference > 0 ? '+' : '' }}{{ $difference }}
            </span>
        </p>
    </div>
@endif