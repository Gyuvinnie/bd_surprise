<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class CountdownController extends Controller
{
    public function index(): JsonResponse
    {
        // Set birthday date in config/birthday.php or .env
        $birthdayDate = config('birthday.date', env('BIRTHDAY_DATE', '2025-12-25 18:00:00'));

        $now      = now();
        $birthday = \Carbon\Carbon::parse($birthdayDate);

        $isPast = $birthday->isPast();
        $diff   = $isPast ? null : $now->diff($birthday);

        return response()->json([
            'success'       => true,
            'data'          => [
                'birthday_date' => $birthday->toIso8601String(),
                'is_past'       => $isPast,
                'remaining'     => $isPast ? null : [
                    'days'    => $diff->days,
                    'hours'   => $diff->h,
                    'minutes' => $diff->i,
                    'seconds' => $diff->s,
                ],
                'server_time'   => $now->toIso8601String(),
            ],
        ]);
    }
}