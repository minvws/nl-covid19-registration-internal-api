<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Exception;
use App\Models\AccountJob;
use App\Models\Organisation;
use App\Models\User;
use App\Providers\TwoFactorAuthenticationProvider;
use App\Services\HorseBatteryService;
use Illuminate\Support\Carbon;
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
            'is_admin' => 'required',
            'is_auditor' => 'bool',
            'organisation' => 'string',
        ]);

        // Fetch organisation if an uuid is given
        $orgId = null;
        if (!empty($request->get('organisation'))) {
            // Check if agb code exists
            $org = Organisation::whereId($request->get('organisation'))->firstOrFail();
            $orgId = $org->id;
        }

        $password = $this->horseBatteryService->generate();

        /** @var User $user */
        $user = User::create([
            "email" => $request->get('email'),
            "name" => $request->get('name'),
            "password" => Hash::make($password),
            "is_admin" => $request->is_admin,
            "is_auditor" => $request->is_auditor ?? false,
            "organisation_id" => $orgId,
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

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     * @throws Exception
     */
    public function reset(Request $request): JsonResponse
    {
        $this->validate($request, [
            'user_email' => 'required|exists:users,email',
        ]);

        /** @var User|null $user */
        $user = User::where("email", $request->user_email)->first();
        if (is_null($user)) {
            return response()->json(['msg' => 'Invalid payload'], 422);
        }

        $password = $this->horseBatteryService->generate();

        $user->forceFill([
            'two_factor_secret' => encrypt($this->authenticationProvider->generateSecretKey()),
            'two_factor_recovery_codes' => null,
            'password' => Hash::make($password),
        ])->save();

        Log::info("changed password for user " . $user->id);

        return response()->json([
            'initial_password' => $password,
            'otp_url' => $user->twoFactorQrCodeUrl(),
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     * @throws Exception
     */
    public function mfareset(Request $request): JsonResponse
    {
        $this->validate($request, [
            'user_id' => 'required|exists:users,id',
        ]);

        /** @var User|null $user */
        $user = User::where("id", $request->user_id)->first();
        if (is_null($user)) {
            return response()->json(['msg' => 'Invalid payload'], 422);
        }

        $user->forceFill([
            'onboarded' => true,
            'active' => true,
            'two_factor_secret' => encrypt($this->authenticationProvider->generateSecretKey()),
            'two_factor_recovery_codes' => null,
            'password_updated_at' => Carbon::now(),
        ]);
        $user->save();

        Log::info("changed 2fa for user " . $user->id);

        return response()->json([
            'otp_url' => $user->twoFactorQrCodeUrl(),
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     * @throws Exception
     */
    public function activate(Request $request): JsonResponse
    {
        $this->validate($request, [
            'user_email' => 'required|exists:users,email',
        ]);

        /** @var User|null $user */
        $user = User::where("email", $request->user_email)->first();
        if (is_null($user)) {
            return response()->json(['msg' => 'Invalid payload'], 422);
        }

        $user->active = true;
        $user->save();

        Log::info("activated user " . $user->id);

        return response()->json([], 204);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     * @throws Exception
     */
    public function deactivate(Request $request): JsonResponse
    {
        $this->validate($request, [
            'user_email' => 'required|exists:users,email',
        ]);

        /** @var User|null $user */
        $user = User::where("email", $request->user_email)->first();
        if (is_null($user)) {
            return response()->json(['msg' => 'Invalid payload'], 422);
        }

        $user->active = false;
        $user->save();

        // Deactivate all underlying users if this user is an admin
        if ($user->is_admin) {
            foreach ($user->createdUsers()->where('active', true)->get() as $createdUser) {
                /** @var User $createdUser */
                $createdUser->active = false;
                $createdUser->save();
            }
        }

        Log::info("deactivated user " . $user->id);

        return response()->json([], 204);
    }

    /**
     * @return JsonResponse
     * @throws ValidationException
     * @throws Exception
     */
    public function getRandomAccountJob(): JsonResponse
    {
        /** @var AccountJob $accountJob */
        $accountJob = AccountJob::where("resolved_at", null)
            ->where("failed", false)
            ->inRandomOrder()
            ->firstOrFail();

        return response()->json([
            "id" => $accountJob->id,
            "created_at" => $accountJob->created_at,
            "email" => $accountJob->email,
            "user_table" => $accountJob->user_table,
            "job_type" => $accountJob->job_type,
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     * @throws Exception
     */
    public function resolveAccountJob(Request $request): JsonResponse
    {
        $this->validate($request, [
            'id' => 'required|exists:account_jobs',
            'failed' => 'required|boolean'
        ]);

        $accountJob = AccountJob::whereId($request->get('id'))
            ->firstOrFail();

        $accountJob->resolved_at = Carbon::now();
        $accountJob->failed = $request->failed;
        $accountJob->save();

        return response()->json($accountJob);
    }
}
