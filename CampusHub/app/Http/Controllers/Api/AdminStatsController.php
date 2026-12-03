<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventComment;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminStatsController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403, 'Admin access required.');

        return response()->json([
            'events' => Event::count(),
            'users' => User::count(),
            'registrations' => Registration::where('status', 'confirmed')->count(),
            'comments' => EventComment::count(),
        ]);
    }
}
