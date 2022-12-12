<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Organisation;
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
        $validator = Validator::make($request->all(), [
            'id' => 'required|uuid',
            'label' => 'required|string',
            'agb_code' => 'required|string',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return new JsonResponse($errors, 422);
        }

        /** @var Organisation $organisation */
        $organisation = Organisation::create([
            'id' => $request->get('id'),
            'label' => $request->get('label'),
            'agb_code' => $request->get('agb_code'),
        ]);

        Log::info("created new organisation " . $organisation->id);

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
    public function update(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'label' => 'required|string',
            'agb_code' => 'required|string',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return new JsonResponse($errors, 422);
        }

        /** @var Organisation $organisation */
        $organisation = Organisation::findOrFail($id);

        $organisation->label = $request->get('label');
        $organisation->agb_code = $request->get('agb_code');
        $organisation->save();

        Log::info("updated organisation " . $organisation->id);

        return response()->json([
            'success' => true
        ]);
    }

    public function list(): JsonResponse
    {
        $organisations = Organisation::all();

        $data = [];
        foreach ($organisations as $organisation) {
            $data[] = $this->toJson($organisation);
        }

        return response()->json($data);
    }

    protected function toJson(Organisation $organisation): array
    {
        return [
            'agb_code' => $organisation->agb_code,
            'label' => $organisation->label,
        ];
    }
}
