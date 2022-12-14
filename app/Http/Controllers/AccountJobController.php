<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\AccountJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AccountJobController extends Controller
{
    public function list(): JsonResponse
    {
        $jobs = AccountJob::whereNull('resolved_at')->get();

        $data = [];
        foreach ($jobs as $job) {
            $data[] = $this->toJson($job);
        }

        return response()->json($data);
    }

    public function listHistory(): JsonResponse
    {
        $jobs = AccountJob::whereNotNull('resolved_at')->get();

        $data = [];
        foreach ($jobs as $job) {
            $data[] = $this->toJson($job);
        }

        return response()->json($data);
    }

    public function entry(string $id): JsonResponse
    {
        $job = AccountJob::whereId($id)->firstOrFail();

        return response()->json($this->toJson($job));
    }

    public function delete(string $id): JsonResponse
    {
        $job = AccountJob::find($id);
        if ($job === null) {
            return response()->json(['error' => 'Job not found'], 404);
        }

        $job->delete();
        return response()->json(['success' => true]);
    }

    public function update(string $id): JsonResponse
    {
        $job = AccountJob::find($id);
        if ($job === null) {
            return response()->json(['error' => 'Job not found'], 404);
        }

        // Update the job here

        return response()->json(['success' => true]);
    }

    public function accept(Request $request, string $id): JsonResponse
    {
        $job = AccountJob::find($id);
        if ($job === null) {
            return response()->json(['error' => 'Job not found'], 404);
        }

        // Accept the job here
        $job->updated_at = Carbon::now();
        $job->resolved_at = Carbon::now();
        $job->response_data = ['status' => 'Accepted by ' . $request->get('email')];
        $job->failed = false;
        $job->save();

        return response()->json(['success' => true]);
    }

    public function reject(Request $request, string $id): JsonResponse
    {
        $job = AccountJob::find($id);
        if ($job === null) {
            return response()->json(['error' => 'Job not found'], 404);
        }

        // Accept the job here
        $job->updated_at = Carbon::now();
        $job->resolved_at = Carbon::now();
        $job->response_data = ['status' => 'Rejected by ' . $request->get('email')];
        $job->failed = true;
        $job->save();

        return response()->json(['success' => true]);
    }

    protected function toJson(AccountJob $job): array
    {
        return [
            'id' => $job->id,
            'user_table' => $job->user_table,
            'job_type' => $job->job_type,
            'failed' => $job->failed,
            'email' => $job->email,
            'created_at' => $job->created_at?->getTimestamp(),
            'updated_at' => $job->updated_at?->getTimestamp(),
            'resolved_at' => $job->resolved_at ? $job->resolved_at->getTimestamp() : null,
            'response' => $job->response_data['status'] ?? null,
        ];
    }
}
