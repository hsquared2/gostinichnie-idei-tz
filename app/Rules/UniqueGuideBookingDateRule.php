<?php

namespace App\Rules;

use App\Models\HuntingBooking;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UniqueGuideBookingDateRule implements ValidationRule
{
    public function __construct(private readonly int $guideId)
    {
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (HuntingBooking::query()
            ->where('guide_id', $this->guideId)
            ->where('date', $value)
            ->exists()
        ) {
            $fail('This guide already has a booking on this date');
        };
    }
}
