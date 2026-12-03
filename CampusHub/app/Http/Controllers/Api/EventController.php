<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));

        $query = Event::query()
            ->withSum([
                'registrations as reserved_seats' => fn (Builder $query) => $query->where('status', 'confirmed'),
            ], 'ticket_quantity')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->orderBy('starts_at');

        /** @var Collection<int, Event> $events */
        $events = $query->get();
        $events = $events
            ->map(fn (Event $event): array => [
                'id' => $event->id,
                'title' => $event->title,
                'category' => $event->category,
                'date' => $event->starts_at->toIso8601String(),
                'location' => $event->location,
                'seats' => max(0, $event->capacity - (int) $event->reserved_seats),
                'image' => $event->image_url,
            ]);

        return response()->json($events);
    }
}
