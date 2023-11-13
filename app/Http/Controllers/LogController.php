<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ViepAuditLog;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class LogController
 *
 * @package App\Http\Controllers
 * @author jthijssen@noxlogic.nl
 */
class LogController extends Controller
{
    public function retrieve(Request $request): JsonResponse
    {
        if ($request->get('from') === null) {
            $entry = ViepAuditLog::orderBy('created_at', 'asc')->first();
        } else {
            // Find the entry we want to start from
            $entry = ViepAuditLog::where('id', $request->get('from'))->first();
        }

        if (!$entry) {
            return response()->json([], Response::HTTP_NOT_FOUND);
        }

        // Find max 1000 entries after the given entry
        $logs = ViepAuditLog::query()
            ->where('created_at', '>=', $entry->created_at)
            ->where('id', '!=', $entry->id)
            ->limit(1000)
            ->orderBy('created_at')
            ->get();

        return response()->json([
            'meta' => [
                'last_uuid' => $logs->last()?->id,
                'total' => $logs->count(),
            ],
            'entries' => $logs,
        ], Response::HTTP_OK);
    }
}
