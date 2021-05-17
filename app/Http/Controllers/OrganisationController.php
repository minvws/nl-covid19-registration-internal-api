<?php

namespace App\Http\Controllers;

use App\Models\Organisation;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * Class OrganisationController
 *
 * @package App\Http\Controllers
 * @author jthijssen@noxlogic.nl
 */
class OrganisationController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     * @throws Exception
     */
    public function create(Request $request): JsonResponse
    {
        $this->validate($request, [
            'id' => 'required|uuid',
            'label' => 'required|string',
            'agb_code' => 'required|string',
        ]);

        /** @var Organisation $organisation */
        $organisation = Organisation::create([
            'id' => $request->get('id'),
            'label' => $request->get('label'),
            'agb_code' => $request->get('agb_code'),
        ]);

        Log::info("created new organisation " . $organisation->id);

        return response()->json([]);
    }
}
