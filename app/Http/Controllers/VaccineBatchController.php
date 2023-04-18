<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\VaccineBatch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Class VaccinationBatchController
 *
 * @package App\Http\Controllers
 * @author jthijssen@noxlogic.nl
 */
class VaccineBatchController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     */
    public function add(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'hpk_code' => 'required|string',
            'product_name' => 'required|string',
            'lot_number' => [
                'required',
                'string',
                Rule::unique(VaccineBatch::class)->where(function ($query) use ($request) {
                    return $query
                        ->where('lot_number', $request->lot_number)
                        ->where('hpk_code', $request->hpk_code);
                })
            ],
            'entry_date' => 'required',
            'expiration_date' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return response()->json($errors, 422);
        }

        VaccineBatch::create([
            'hpk_code' => $request->get('hpk_code'),
            'product_name' => $request->get('product_name'),
            'lot_number' => $request->get('lot_number'),
            'entry_date' => new \Carbon\Carbon($request->get('entry_date')),
            'expiration_date' => new \Carbon\Carbon($request->get('expiration_date')),
        ]);

        Log::info("created new vaccine batch " . $request->get('hpk_code'));

        return response()->json([
            'success' => true
        ]);
    }

    /**
     * @return JsonResponse
     */
    public function list(): JsonResponse
    {
        return response()->json(VaccineBatch::all([
            'hpk_code', 'product_name', 'lot_number', 'entry_date', 'expiration_date'
        ]));
    }
}
