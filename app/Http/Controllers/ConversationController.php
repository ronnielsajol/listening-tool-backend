<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Conversation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ConversationController extends Controller
{
  public function index(Request $request): JsonResponse
  {
    $conversation = Conversation::where('apify_run_id', $request->query('run_id'))->first();

    if ($conversation === null) {
      return response()->json(['message' => 'Conversation not found.'], 404);
    }

    return response()->json($conversation);
  }

  public function store(Request $request): JsonResponse
  {
    $validated = $request->validate([
      'apify_run_id' => ['required', 'string'],
      'messages'     => ['required', 'array'],
    ]);

    $conversation = Conversation::create($validated);

    return response()->json($conversation, 201);
  }

  public function update(Request $request, string $id): JsonResponse
  {
    $conversation = Conversation::findOrFail($id);

    $validated = $request->validate([
      'messages' => ['required', 'array'],
    ]);

    $conversation->update($validated);

    return response()->json($conversation);
  }
}
