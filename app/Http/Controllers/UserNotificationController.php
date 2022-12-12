<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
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
        $validator = Validator::make($request->all(), [
            'datetime' => 'required|date_format:Y-m-d\TH:i:sP',
            'registrant' => 'required|email|exists:users,email',
            'message' => 'required',
            'source' => 'nullable|string',
            'source_row' => 'nullable|string',
            'source_filename' => 'nullable|string',
            'source_submitted_at' => 'nullable|date_format:Y-m-d\TH:i:sP',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return new JsonResponse($errors, 422);
        }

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
