<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Dossier;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

/**
 * Class ZkviController
 *
 * @package App\Http\Controllers
 * @author jthijssen@noxlogic.nl
 */
class ZkviController extends Controller
{
    /**
     * @param string $id
     * @return JsonResponse
     */
    public function retrieve(string $id): JsonResponse
    {
        $dossier = Dossier::whereDossierId($id)->firstOrFail();
        return response()->json($dossier);
    }

    /**
     * Mark the given inspection request as being read (synchronize)
     *
     * @param string $id
     * @return JsonResponse
     */
    public function markRead(string $id): JsonResponse
    {
        /** @var Dossier $dossier */
        $dossier = Dossier::whereDossierId($id)->firstOrFail();

        $dossier->synchronised_at = Carbon::now();
        $dossier->synchronised = true;
        $dossier->save();

        Log::info("marking dossier as read " . $dossier->id);

        return response()->json([
            'success' => true
        ]);
    }
}
