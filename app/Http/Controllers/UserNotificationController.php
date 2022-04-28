<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * Class UserNotificationController
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class UserNotificationController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     */
    public function create(Request $request): JsonResponse
    {
        $this->validate($request, [
            'datetime' => 'required|date_format:Y-m-d\TH:i:sP',
            'registrant' => 'required|email|exists:users,email',
            'message' => 'required',
            'source' => 'nullable|string',
            'source_row' => 'nullable|string',
            'source_filename' => 'nullable|string',
            'source_submitted_at' => 'nullable|date_format:Y-m-d\TH:i:sP',
        ]);

        $user = User::whereEmail($request->get('registrant'))->firstOrFail();
        UserNotification::create([
            'message' => $request->get('message'),
            'user_id' => $user->id,
            'registered_at' => $request->get('datetime'),
            'source' => $request->get('source'),
            'source_row' => $request->get('source_row'),
            'source_filename' => $request->get('source_filename'),
            'source_submitted_at' => $request->get('source_submitted_at'),
        ]);

        Log::info("created new notification for " . $user->id);

        return response()->json([
            'success' => true
        ]);
    }
}
