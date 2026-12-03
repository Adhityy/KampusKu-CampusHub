<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventCommentController extends Controller
{
    public function store(Request $request, Event $event): JsonResponse
    {
        $content = $request->input('content');
        if (\is_string($content)) {
            $request->merge(['content' => \trim(\strip_tags($content))]);
        }

        $data = $request->validate([
            'content' => ['required', 'string', 'max:5000'],
            'rating' => ['required', 'integer', 'between:1,5'],
        ]);

        $comment = $event->comments()->create([
            ...$data,
            'user_id' => $request->user()->id,
        ])->load('user:id,name');

        return response()->json([
            'id' => $comment->id,
            'event_id' => $comment->event_id,
            'user_id' => $comment->user_id,
            'content' => $comment->content,
            'rating' => $comment->rating,
            'created_at' => $comment->created_at->toIso8601String(),
            'user' => $comment->user,
        ], 201);
    }
}
