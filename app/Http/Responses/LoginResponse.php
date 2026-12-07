<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        $target = match (true) {
            (bool) $user?->is_admin => route('admin.attendance'),
            $user?->employee_id !== null => route('attendance.me'),
            default => route('home'),
        };

        return $request->wantsJson()
            ? response()->json(['two_factor' => false])
            : redirect()->intended($target);
    }
}
