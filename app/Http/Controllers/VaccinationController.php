<?php

namespace App\Http\Controllers;

use App\Models\Vaccination;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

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
        return response()->json(Vaccination::whereNull('synchronised_at')->pluck('id'));
    }

    /**
     * @return JsonResponse
     */
    public function synchronised(): JsonResponse
    {
        return response()->json(Vaccination::whereNotNull('synchronised_at')->pluck('id'));
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function vaccination(int $id): JsonResponse
    {
        $vaccination = Vaccination::findOrFail($id);
        return response()->json($vaccination);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function markRead(int $id): JsonResponse
    {
        /** @var Vaccination $vaccination */
        $vaccination = Vaccination::findOrFail($id);
        if ($vaccination->synchronised_at !== null) {
            abort(409);
        }
        $vaccination->synchronised_at = Carbon::now();
        $vaccination->save();
        return response()->json([
            'success' => true
        ]);
    }
}
