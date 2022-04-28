<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

/**
 * Class RegistrantController
 *
 * @package App\Http\Controllers
 * @author jthijssen@noxlogic.nl
 */
class RegistrantController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function random(): JsonResponse
    {
        /** @var User $registrant */
        $registrant = User::whereSynchronised(false)
            ->inRandomOrder()
            ->firstOrFail();

        return response()->json([
            'id' => $registrant->id,
            'email' => $registrant->email,
            'is_admin' => $registrant->is_admin,
            'is_auditor' => $registrant->is_auditor,
            'created_by' => $registrant->created_by,
            'active' => $registrant->active,
        ]);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function markRead(string $id): JsonResponse
    {
        /** @var User $registrant */
        $registrant = User::whereId($id)->firstOrFail();
        if ($registrant->synchronised) {
            abort(409);
        }

        $registrant->synchronised_at = Carbon::now();
        $registrant->synchronised = true;
        $registrant->save();

        Log::info("marking user as read " . $registrant->id);

        return response()->json([
            'success' => true
        ]);
    }
}
