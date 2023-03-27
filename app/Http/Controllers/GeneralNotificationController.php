<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\GeneralNotification;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class OrganisationController
 *
 * @package App\Http\Controllers
 * @author jthijssen@noxlogic.nl
 */
class GeneralNotificationController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     * @throws Exception
     */
    public function create(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'uuid' => 'required|string',
            'title' => 'required|array',
            'title.*' => 'string',
            'description' => 'required|array',
            'description.*' => 'string',
            'category' => 'required|string',
            'notification_class' => 'required|string',
            'start_date' => 'nullable|string',
            'end_date' => 'nullable|string',
            'needs_confirmation' => 'nullable|boolean',
            'is_enabled' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return new JsonResponse($errors, 422);
        }

        /** @var GeneralNotification $generalNotification */
        $generalNotification = new GeneralNotification([
            'title' => $request->get('title'),
            'description' => $request->get('description'),
            'category' => $request->get('category'),
            'notification_class' => $request->get('notification_class'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'needs_confirmation' => $request->get('needs_confirmation'),
            'is_enabled' => $request->get('is_enabled'),
        ]);
        $generalNotification->uuid = $request->get('uuid');
        $generalNotification->save();

        Log::info("created new general notification " . $generalNotification->uuid);

        return response()->json([
            'success' => true
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     * @throws Exception
     */
    public function update(Request $request, string $uuid): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|array',
            'title.*' => 'string',
            'description' => 'required|array',
            'description.*' => 'string',
            'category' => 'required|string',
            'notification_class' => 'required|string',
            'start_date' => 'nullable|string',
            'end_date' => 'nullable|string',
            'needs_confirmation' => 'nullable|boolean',
            'is_enabled' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return new JsonResponse($errors, 422);
        }

        /** @var GeneralNotification $generalNotification */
        $generalNotification = GeneralNotification::whereUuid($uuid)->firstOrFail();

        $generalNotification->title = $request->get('title');
        $generalNotification->description = $request->get('description');
        $generalNotification->category = $request->get('category');
        $generalNotification->notification_class = $request->get('notification_class');
        $generalNotification->start_date = $request->get('start_date');
        $generalNotification->end_date = $request->get('end_date');
        $generalNotification->needs_confirmation = $request->get('needs_confirmation');
        $generalNotification->is_enabled = $request->get('is_enabled');
        $generalNotification->save();

        Log::info("updated general notification " . $uuid);

        return response()->json([
            'success' => true
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     * @throws Exception
     */
    public function delete(Request $request, string $uuid): JsonResponse
    {
        /** @var GeneralNotification $generalNotification */
        $generalNotification = GeneralNotification::whereUuid($uuid)->firstOrFail();

        Log::info("deleted general notification " . $uuid);

        $generalNotification->delete();

        return response()->json([
            'success' => true
        ]);
    }
}
