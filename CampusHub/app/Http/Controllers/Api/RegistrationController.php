<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $registrations = $request->user()
            ->registrations()
            ->with('event')
            ->latest()
            ->get()
            ->map(fn (Registration $registration): array => $this->formatRegistration($registration));

        return response()->json($registrations);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $registration = DB::transaction(function () use ($request, $data): Registration|string {
            $event = Event::query()->lockForUpdate()->findOrFail($data['event_id']);
            $existing = Registration::query()
                ->where('user_id', $request->user()->id)
                ->where('event_id', $event->id)
                ->first();

            if ($existing?->status === 'confirmed') {
                return 'duplicate';
            }

            $reservedSeats = (int) $event->registrations()
                ->where('status', 'confirmed')
                ->sum('ticket_quantity');

            if ($event->capacity - $reservedSeats < $data['quantity']) {
                return 'sold_out';
            }

            $attributes = [
                'ticket_code' => 'TIX-'.Str::upper(Str::random(8)),
                'ticket_quantity' => $data['quantity'],
                'status' => 'confirmed',
            ];

            if ($existing) {
                $existing->update($attributes);

                return $existing->load('event');
            }

            return $request->user()->registrations()->create([
                ...$attributes,
                'event_id' => $event->id,
            ])->load('event');
        });

        if ($registration === 'duplicate') {
            return response()->json(['message' => 'You are already registered for this event.'], 409);
        }

        if ($registration === 'sold_out') {
            return response()->json(['message' => 'Not enough seats are available.'], 409);
        }

        return response()->json($this->formatRegistration($registration), 201);
    }

    public function destroy(Request $request, Registration $registration): JsonResponse
    {
        abort_unless($registration->user_id === $request->user()->id, 403);

        if ($registration->status !== 'cancelled') {
            $registration->update(['status' => 'cancelled']);
        }

        return response()->json([
            'message' => 'Registration cancelled successfully.',
            'registration' => $this->formatRegistration($registration->load('event')),
        ]);
    }

    private function formatRegistration(Registration $registration): array
    {
        return [
            'id' => $registration->id,
            'user_id' => $registration->user_id,
            'event_id' => $registration->event_id,
            'ticket_code' => $registration->ticket_code,
            'ticket_quantity' => $registration->ticket_quantity,
            'status' => $registration->status,
            'registered_at' => $registration->created_at->toIso8601String(),
            'event' => [
                'id' => $registration->event->id,
                'title' => $registration->event->title,
                'date' => $registration->event->starts_at->toIso8601String(),
                'location' => $registration->event->location,
            ],
        ];
    }
}
