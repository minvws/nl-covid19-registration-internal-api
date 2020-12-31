<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Providers\Google2FA;
use App\Providers\TwoFactorAuthenticationProvider;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * Class UserController
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class UserController extends Controller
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
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
        ]);

        $password = User::password();
        /** @var User $user */
        $user = User::create([
            "email" => $request->get('email'),
            "name" => $request->get('name'),
            "password" => Hash::make($password),
            "is_admin" => true
        ]);

        $provider = new TwoFactorAuthenticationProvider(new Google2FA);
        $user->forceFill([
            'two_factor_secret' => encrypt($provider->generateSecretKey()),
            'two_factor_recovery_codes' => null,
            'onboarded' => true,
        ])->save();

        return response()->json([
            'initial_password' => $password,
            'otp_url' => $user->twoFactorQrCodeUrl(),
        ]);
    }
}
