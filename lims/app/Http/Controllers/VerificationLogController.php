<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\VerificationLog;
use App\Models\TestRequest;
use App\Models\Sample;
use App\Models\SampleTestParameter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationLogController extends Controller
{
    /**
     * Store a verification log entry.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'test_request_id' => 'required|exists:test_requests,id',
            'sample_id' => 'nullable|exists:samples,id',
            'sample_test_parameter_id' => 'nullable|exists:sample_test_parameters,id',
            'role' => 'required|in:penyelia,manajer_teknis,kasi_kesmas',
            'stage' => 'required|in:penyelia_verify,manajer_teknis_validate,kasi_approve',
            'action' => 'required|in:approve,reject_revision',
            'notes' => 'nullable|string',
        ]);

        $actor = Auth::user();

        $log = VerificationLog::create([
            'test_request_id' => $validated['test_request_id'],
            'sample_id' => $validated['sample_id'],
            'sample_test_parameter_id' => $validated['sample_test_parameter_id'],
            'actor_id' => $actor->id,
            'role_snapshot' => $validated['role'],
            'stage' => $validated['stage'],
            'action' => $validated['action'],
            'notes' => $validated['notes'] ?? '',
            'created_at' => now(),
        ]);

        // Update test_request status based on stage and action
        $this->updateTestRequestStatus($validated);

        return response()->json([
            'success' => true,
            'log_id' => $log->id,
        ]);
    }

    /**
     * Update test_request status based on verification stage.
     *
     * @param  array  $validated
     * @return void
     */
    private function updateTestRequestStatus(array $validated)
    {
        $testRequest = TestRequest::find($validated['test_request_id']);
        $stage = $validated['stage'];
        $action = $validated['action'];

        // Determine next status based on current stage and action
        $nextStatus = $testRequest->status;

        if ($stage === 'penyelia_verify') {
            if ($action === 'approve') {
                $nextStatus = 'pending_manajer_teknis';
            } elseif ($action === 'reject_revision') {
                $nextStatus = 'revision';
            }
        } elseif ($stage === 'manajer_teknis_validate') {
            if ($action === 'approve') {
                $nextStatus = 'pending_kasi';
            } elseif ($action === 'reject_revision') {
                $nextStatus = 'pending_penyelia'; // Return to penyelia
            }
        } elseif ($stage === 'kasi_approve') {
            if ($action === 'approve') {
                $nextStatus = 'approved';
            } elseif ($action === 'reject_revision') {
                $nextStatus = 'revision';
            }
        }

        $testRequest->status = $nextStatus;
        $testRequest->save();
    }
}