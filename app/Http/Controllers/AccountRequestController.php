<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\AccountRequest;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

/**
 * Class AccountRequestController
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class AccountRequestController extends Controller
{
    /**
     * @param string $id
     * @return JsonResponse
     */
    public function accountRequest(string $id): JsonResponse
    {
        $accountRequest = AccountRequest::whereId($id)->firstOrFail();
        return response()->json($accountRequest);
    }

    /**
     * @return JsonResponse
     */
    public function random(): JsonResponse
    {
        $accountRequest = AccountRequest::whereSynchronised(false)
            ->inRandomOrder()
            ->firstOrFail();
        return response()->json($accountRequest);
    }

    /**
     * @return JsonResponse
     */
    public function list(): JsonResponse
    {
        $accountRequests = AccountRequest::whereSynchronised(false)->get();
        return response()->json($accountRequests);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function markRead(string $id): JsonResponse
    {
        /** @var AccountRequest $accountRequest */
        $accountRequest = AccountRequest::whereId($id)->firstOrFail();
        if ($accountRequest->synchronised) {
            abort(409);
        }
        $accountRequest->synchronised_at = Carbon::now();
        $accountRequest->synchronised = true;
        $accountRequest->save();
        return response()->json([
            'success' => true
        ]);
    }

    /**
     * @return JsonResponse
     */
    public function unSynchronisedCount(): JsonResponse
    {
        return response()->json(AccountRequest::whereSynchronised(false)->count());
    }

    /**
     * @return JsonResponse
     */
    public function synchronisedCount(): JsonResponse
    {
        return response()->json(AccountRequest::whereSynchronised(true)->count());
    }
}
