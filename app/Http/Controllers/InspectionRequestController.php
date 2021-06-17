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
            'payload' => 'required',
        ]);

        $inspectionRequest = InspectionRequest::whereId($request->get('id'))
            ->firstOrFail();

        // Save response into the existing inspection request
        $inspectionRequest->response = $request->get('payload');
        $inspectionRequest->failed = $request->get('is_failed');
        $inspectionRequest->save();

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
        $inspectionRequest = InspectionRequest::whereResponse(null)
            ->where("failed", false)
            ->inRandomOrder()
            ->firstOrFail();
        // Add the public key that will be used to encrypt the information coming back from harrie-5
        $inspectionRequest["public_key"] = config("crypto.inspections_public_key");
        return response()->json($inspectionRequest);
    }

    /**
     * returns the number of unsynchronized requests
     *
     * @return JsonResponse
     */
    public function unSynchronisedCount(): JsonResponse
    {
        return response()->json(InspectionRequest::whereResponse(null)->count());
    }

    /**
     * returns the number of synchronized requests
     *
     * @return JsonResponse
     */
    public function synchronisedCount(): JsonResponse
    {
        return response()->json(InspectionRequest::whereResponseNot(null)->count());
    }
}
