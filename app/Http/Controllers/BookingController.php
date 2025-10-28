<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\HuntingBooking;
use Throwable;

class BookingController extends Controller
{
    public function store(BookingRequest $request)
    {
        try {
            HuntingBooking::create($request->validated());
        } catch (Throwable $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Booking success',
        ]);
    }
}
