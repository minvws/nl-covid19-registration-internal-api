<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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
            'datetime' => 'required|date_format:Y-m-d\TH:i:s.uP',
            'registrant' => 'required|email|exists:users,email',
            'message' => 'required',
        ]);

        $user = User::whereEmail($request->get('registrant'))->firstOrFail();
        UserNotification::create([
            'message' => $request->get('message'),
            'user_id' => $user->id,
            'registered_at' => $request->get('datetime'),
        ]);

        return response()->json([
            'success' => true
        ]);
    }
}
