<?php

namespace App\Http\Controllers;

use App\Models\InspectionRequest;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * Class InspectionRequestController
 *
 * @package App\Http\Controllers
 * @author jthijssen@noxlogic.nl
 */
class InspectionRequestController extends Controller
{
    /**
     * updates a given request a with new response
     *
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     */
    public function update(Request $request): JsonResponse
    {
        $this->validate($request, [
            'id' => 'required|string',
            'response' => 'required|string',
        ]);

        $inspectionRequest = InspectionRequest::whereId($request->get('id'))
            ->where('synchronized', true)
            ->firstOrFail()
        ;

        // Save response into the existing inspection request
        $inspectionRequest->response = $request->get('response');
        $inspectionRequest->save();

        return response()->json([
            'success' => true
        ]);
    }

    /**
     * Mark the given inspection request as being read (synchronize)
     *
     * @param string $id
     * @return JsonResponse
     */
    public function markRead(string $id): JsonResponse
    {
        /** @var InspectionRequest $inspectionRequest */
        $inspectionRequest = InspectionRequest::whereId($id)->firstOrFail();
        if ($inspectionRequest->synchronised) {
            abort(409);
        }
        $inspectionRequest->synchronised_at = Carbon::now();
        $inspectionRequest->synchronised = true;
        $inspectionRequest->save();

        Log::info("marking inspection request as read " . $inspectionRequest->id);

        return response()->json([
            'success' => true
        ]);
    }

    /**
     * Return a random unsynchronized request
     *
     * @return JsonResponse
     */
    public function random(): JsonResponse
    {
        $inspectionRequest = InspectionRequest::whereSynchronised(false)
            ->inRandomOrder()
            ->firstOrFail();
        return response()->json($inspectionRequest);
    }

    /**
     * returns the number of unsynchronized requests
     *
     * @return JsonResponse
     */
    public function unSynchronisedCount(): JsonResponse
    {
        return response()->json(InspectionRequest::whereSynchronised(false)->count());
    }

    /**
     * returns the number of synchronized requests
     *
     * @return JsonResponse
     */
    public function synchronisedCount(): JsonResponse
    {
        return response()->json(InspectionRequest::whereSynchronised(true)->count());
    }
}
