<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Vaccination;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

/**
 * Class VaccinationController
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class VaccinationController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function unSynchronised(): JsonResponse
    {
        return response()->json(Vaccination::whereSynchronised(false)->pluck('id'));
    }

    /**
     * @return JsonResponse
     */
    public function synchronised(): JsonResponse
    {
        return response()->json(Vaccination::whereSynchronised(true)->pluck('id'));
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function vaccination(string $id): JsonResponse
    {
        $vaccination = Vaccination::whereId($id)->firstOrFail();
        return response()->json($vaccination);
    }

    /**
     * @return JsonResponse
     */
    public function random(): JsonResponse
    {
        $vaccination = Vaccination::whereSynchronised(false)
            ->inRandomOrder()
            ->firstOrFail();
        return response()->json($vaccination);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function markRead(string $id): JsonResponse
    {
        /** @var Vaccination $vaccination */
        $vaccination = Vaccination::whereId($id)->firstOrFail();
        if ($vaccination->synchronised) {
            abort(409);
        }
        $vaccination->synchronised_at = Carbon::now();
        $vaccination->synchronised = true;
        $vaccination->save();

        Log::info("marking vaccination as read " . $vaccination->id);

        return response()->json([
            'success' => true
        ]);
    }

    /**
     * @return JsonResponse
     */
    public function unSynchronisedCount(): JsonResponse
    {
        return response()->json(Vaccination::whereSynchronised(false)->count());
    }

    /**
     * @return JsonResponse
     */
    public function synchronisedCount(): JsonResponse
    {
        return response()->json(Vaccination::whereSynchronised(true)->count());
    }
}
