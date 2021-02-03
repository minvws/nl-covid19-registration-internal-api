<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Providers\TwoFactorAuthenticationProvider;
use App\Services\HorseBatteryService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * Class UserController
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class UserController extends Controller
{
    /** @var HorseBatteryService */
    protected $horseBatteryService;
    /** @var TwoFactorAuthenticationProvider */
    protected $authenticationProvider;

    /**
     * UserController constructor.
     *
     * @param HorseBatteryService $horseBatteryService
     * @param TwoFactorAuthenticationProvider $authenticationProvider
     */
    public function __construct(
        HorseBatteryService $horseBatteryService,
        TwoFactorAuthenticationProvider $authenticationProvider
    ) {
        $this->horseBatteryService = $horseBatteryService;
        $this->authenticationProvider = $authenticationProvider;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     * @throws Exception
     */
    public function create(Request $request): JsonResponse
    {
        $this->validate($request, [
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
        ]);

        $password = $this->horseBatteryService->generate();

        /** @var User $user */
        $user = User::create([
            "email" => $request->get('email'),
            "name" => $request->get('name'),
            "password" => Hash::make($password),
            "is_admin" => true
        ]);

        $user->forceFill([
            'two_factor_secret' => encrypt($this->authenticationProvider->generateSecretKey()),
            'two_factor_recovery_codes' => null,
            'onboarded' => true,
        ])->save();

        Log::info("created new user " . $user->id);

        return response()->json([
            'initial_password' => $password,
            'otp_url' => $user->twoFactorQrCodeUrl(),
        ]);
    }
}
