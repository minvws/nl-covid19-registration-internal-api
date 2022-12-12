<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Exception;
use App\Models\AccountJob;
use App\Models\Organisation;
use App\Models\User;
use App\Providers\TwoFactorAuthenticationProvider;
use Illuminate\Support\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Minvws\HorseBattery\PasswordGenerator;

/**
 * Class UserController
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 * @author jthijssen@noxlogic.nl
 */
class UserController extends Controller
{
    protected PasswordGenerator $passwordService;
    protected TwoFactorAuthenticationProvider $authenticationProvider;

    public function __construct(
        PasswordGenerator $passwordService,
        TwoFactorAuthenticationProvider $authenticationProvider
    ) {
        $this->passwordService = $passwordService;
        $this->authenticationProvider = $authenticationProvider;
    }

    public function list(Request $request): JsonResponse
    {
        $builder = User::query();

        $users = $builder
           ->when($request->get('filter'), function ($builder, $filter) {
               return $builder
                   ->leftJoin('organisations', 'users.organisation_id', '=', 'organisations.id')
                   ->whereRaw('LOWER("users"."email") LIKE \'%' . strtolower($filter) . '%\'')
                   ->orWhereRaw('LOWER("organisations"."label") LIKE \'%' . strtolower($filter) . '%\'')
                   ->orWhereRaw('LOWER("organisations"."agb_code") LIKE \'%' . strtolower($filter) . '%\'')
               ;
           });

        $since = $request->get('since', 0);
        if ($since) {
            $users = $users
                ->where('users.updated_at', '>', Carbon::createFromTimestamp($since))
                ->orWhere('users.created_at', '>', Carbon::createFromTimestamp($since))
            ;
        }

        $pageLength = $request->get('pagelength', 50);
        $users = $users->paginate((int)$pageLength);

        $data = [
            'meta' => [
                'total' => $users->total(),
                'count' => $users->count(),
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
            ],
            'entries' => []
        ];

        foreach ($users as $user) {
            $data['entries'][] = $this->toJson($user);
        }

        return new JsonResponse($data);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     * @throws Exception
     */
    public function create(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'is_admin' => 'required',
            'is_auditor' => 'bool',
            'organisation' => 'string',
            'agb_code' => 'string|nullable',
            'password' => 'string|nullable',
            'two_factor_secret' => 'string|nullable',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return new JsonResponse($errors, 422);
        }

        $user = User::whereEmail($request->get('email'))->first();
        if ($user) {
            return new JsonResponse(['email' => 'Email already exists'], 422);
        }

        // Fetch organisation if an uuid is given
        $orgId = null;
        if (!empty($request->get('agb_code'))) {
            // Check if agb code exists
            $org = Organisation::whereAgbCode($request->get('agb_code'))->first();
            $orgId = $org?->id;
        }
        if ($orgId === null && !empty($request->get('organisation'))) {
            // Check if organisation exists
            $org = Organisation::where($request->get('organisation'))->firstOrFail();
            $orgId = $org->id;
        }

        if ($request->has('password')) {
            $password = $request->get('password');
        } else {
            $password = $this->passwordService->generate();
        }

        /** @var User $user */
        $user = User::create([
            "email" => $request->get('email'),
            "name" => $request->get('name'),
            "password" => Hash::make($password),
            "is_admin" => $request->is_admin,
            "is_auditor" => $request->is_auditor ?? false,
            "organisation_id" => $orgId,
        ]);

        if ($request->has('two_factor_secret')) {
            $twoFactorSecret = $request->get('two_factor_secret');
        } else {
            $twoFactorSecret = $this->authenticationProvider->generateSecretKey();
        }

        $user->forceFill([
            'two_factor_secret' => encrypt($twoFactorSecret),
            'two_factor_recovery_codes' => null,
            'onboarded' => true,
        ])->save();

        Log::info("created new user " . $user->id);

        return response()->json([
            'initial_password' => $password,
            'otp_url' => $user->twoFactorQrCodeUrl(),
        ]);
    }

    public function fetch(string $email): JsonResponse
    {
        $user = User::whereEmail($email)->firstOrFail();

        return new JsonResponse($this->toJson($user));
    }

    public function update(Request $request, string $email): JsonResponse
    {
        $user = User::whereEmail($email)->firstOrFail();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'is_admin' => 'required',
            'is_auditor' => 'bool',
            'agb_code' => 'string|nullable',
            'password' => 'string|nullable',
            'two_factor_secret' => 'string|nullable',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return new JsonResponse($errors, 422);
        }

        /** @var User $user */
        $user->forceFill([
            "name" => $request->get('name'),
            "is_admin" => $request->is_admin ?? false,
            "is_auditor" => $request->is_auditor ?? false,
        ]);


        // Fetch organisation if an uuid is given
        if ($request->has('agb_code')) {
            // If agb code is empty, it will set organisation to null
            $org = Organisation::whereAgbCode($request->get('agb_code'))->first();
            $user->organisation_id = $org?->id;
        }

        if ($request->has('password')) {
            $user->password = Hash::make($request->get('password'));
        }

        if ($request->has('two_factor_secret')) {
            $user->two_factor_secret = encrypt($request->get('two_factor_secret'));
        }

        $user->save();

        Log::info("updated user " . $user->id);

        return new JsonResponse([], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     * @throws Exception
     */
    public function reset(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_email' => 'required|exists:users,email',
            'password' => 'nullable|string',
            'two_factor_secret' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return new JsonResponse($errors, 422);
        }

        /** @var User|null $user */
        $user = User::where("email", $request->user_email)->first();
        if (is_null($user)) {
            return response()->json(['msg' => 'Invalid payload'], 422);
        }

        // Save twofactor (should always be set, or generate new one if not set)

        if ($request->has('two_factor_secret')) {
            $twoFactorSecret = $request->get('two_factor_secret');
        } else {
            $twoFactorSecret = $this->authenticationProvider->generateSecretKey();
        }

        $user->forceFill([
            'two_factor_secret' => encrypt($twoFactorSecret),
            'two_factor_recovery_codes' => null,
        ]);

        // Save password (if set and null, it should not be changed). If not set,
        // generate new password, and if set and not null, set password to given value
        if ($request->has('password')) {
            $password = $request->get('password');
        } else {
            $password = $this->passwordService->generate();
        }

        if ($password !== null) {
            $user->forceFill([
                'password' => Hash::make($password),
                'password_updated_at' => null,
            ]);
        }

        $user->save();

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
        $validator = Validator::make($request->all(), [
            'user_email' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return new JsonResponse($errors, 422);
        }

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
        $validator = Validator::make($request->all(), [
            'user_email' => 'required|exists:users,email',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return new JsonResponse($errors, 422);
        }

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
        $validator = Validator::make($request->all(), [
            'user_email' => 'required|exists:users,email',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return new JsonResponse($errors, 422);
        }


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
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:account_jobs',
            'failed' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return new JsonResponse($errors, 422);
        }

        /** @var AccountJob $accountJob */
        $accountJob = AccountJob::whereId($request->get('id'))
            ->firstOrFail();

        $accountJob->resolved_at = Carbon::now();
        $accountJob->failed = $request->failed;
        $accountJob->save();

        return response()->json($accountJob);
    }

    protected function toJson(User $user): array
    {
        $organisation = null;

        if ($user->organisation) {
            $organisation = [
                'id' => $user->organisation->id,
                'name' => $user->organisation->label,
                'agb_code' => $user->organisation->agb_code,
            ];
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'email_verified_at' => $user->email_verified_at,
            'is_admin' => $user->is_admin,
            'is_auditor' => $user->is_auditor,
            'onboarded' => $user->onboarded,
            'password_updated_at' => $user->password_updated_at,
            'created_by' => $user->created_by,
            'active' => $user->active,
            'last_login_at' => $user->last_login_at,
            'organisation' => $organisation,
            'agb_code' => $user->organisation?->agb_code,
        ];
    }
}
