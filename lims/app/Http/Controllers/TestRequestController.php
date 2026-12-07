<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateTestRequestRequest;
use App\Models\TestRequest;
use App\Models\Sample;
use App\Models\SampleTestParameter;
use App\Models\SampleCategoryParameter;
use App\Models\SamplingSchedule;
use App\Models\Parameter;
use App\Models\User;
use App\Models\Customer;
use App\Models\SampleCategory;
use Illuminate\Http\Request;

class TestRequestController extends Controller
{
    public function store(CreateTestRequestRequest $request)
    {
        $testRequest = TestRequest::create([
            'fpps_number' => $request->fpps_number,
            'customer_id' => $request->customer_id,
            'delivery_type' => $request->delivery_type,
            'request_date' => $request->request_date,
            'sampling_date' => $request->sampling_date,
            'total_samples' => $request->total_samples,
            'status' => 'registered',
            'created_by' => auth()->user()->id,
            'source_system' => 'internal',
        ]);

        $sampleCount = 0;
        for ($i = 0; $i < $request->total_samples; $i++) {
            $sampleCategoryId = $request->sample_category_id[$i] ?? null;
            $sampleCode = $request->sample_code[$i] ?? '';
            $sampleLabel = $request->sample_label[$i] ?? null;
            $assignedAnalystId = $request->assigned_analyst_id[$i] ?? null;

            $sample = Sample::create([
                'test_request_id' => $testRequest->id,
                'sample_category_id' => $sampleCategoryId,
                'sample_code' => $sampleCode,
                'sample_label' => $sampleLabel,
                'status' => 'pending',
            ]);

            $parameterIds = $request->parameter_ids[$i] ?? [];
            foreach ($parameterIds as $paramId) {
                $parameter = Parameter::find($paramId);
                $scp = SampleCategoryParameter::where('sample_category_id', $sampleCategoryId)
                    ->where('parameter_id', $paramId)->first();
                $tariffSnapshot = 0.00;
                $comparisonTypeSnapshot = 'max';
                $minValueSnapshot = null;
                $maxValueSnapshot = null;
                $exactValueSnapshot = null;
                $standardLabelSnapshot = $parameter->name;
                $unitSnapshot = $parameter->default_unit ?? '';
                if ($scp) {
                    $tariffSnapshot = $scp->tariff;
                    $comparisonTypeSnapshot = $scp->comparison_type;
                    $minValueSnapshot = $scp->min_value;
                    $maxValueSnapshot = $scp->max_value;
                    $exactValueSnapshot = $scp->exact_value;
                    $standardLabelSnapshot = $scp->standard_label;
                    $unitSnapshot = $scp->unit ?? $parameter->default_unit;
                }
                $stp = SampleTestParameter::create([
                    'sample_id' => $sample->id,
                    'sample_category_parameter_id' => $scp?->id ?? null,
                    'assigned_analyst_id' => $assignedAnalystId,
                    'analysis_date' => null,
                    'input_mode' => 'direct',
                    'formula_type_used' => null,
                    'raw_data' => null,
                    'calculated_value' => null,
                    'final_value_numeric' => null,
                    'final_value_text' => null,
                    'compliance_status' => 'PENDING',
                    'item_status' => 'assigned',
                    'revision_notes' => null,
                    'unit_snapshot' => $unitSnapshot,
                    'comparison_type_snapshot' => $comparisonTypeSnapshot,
                    'min_value_snapshot' => $minValueSnapshot,
                    'max_value_snapshot' => $maxValueSnapshot,
                    'exact_value_snapshot' => $exactValueSnapshot,
                    'standard_label_snapshot' => $standardLabelSnapshot,
                    'tariff_snapshot' => $tariffSnapshot,
                    'submitted_at' => null,
                ]);
            }
            $sampleCount++;
        }

        $totalTariff = 0.00;
        $stps = SampleTestParameter::where('sample_id', function ($q) use ($testRequest) {
            $q->from('samples')->where('test_request_id', $testRequest->id);
        })->get();
        foreach ($stps as $stp) { $totalTariff += $stp->tariff_snapshot; }
        $testRequest->total_tariff = $totalTariff;
        $testRequest->save();

        if ($request->delivery_type === 'sampling_lokasi') {
            $plannedDate = $request->planned_date ?? null;
            $locationAddress = $request->location_address ?? null;
            $officerId = $request->officer_id ?? null;
            $officerName = $request->officer_name ?? null;
            if ($plannedDate && $locationAddress) {
                SamplingSchedule::create([
                    'test_request_id' => $testRequest->id,
                    'planned_date' => $plannedDate,
                    'location_address' => $locationAddress,
                    'officer_id' => $officerId,
                    'officer_name' => $officerName,
                    'status' => 'scheduled',
                    'notes' => 'Dibuat otomatis saat registrasi FPPS',
                ]);
            }
        }

        return redirect()->route('test-requests.show', $testRequest->id)
            ->with('success', 'FPPS berhasil didaftarkan. ' . $sampleCount . ' sampel siap diuji. Total tarif: Rp ' . number_format($totalTariff, 2, ',', '.'));
    }
    public function create()
    {
        $customers = Customer::where('is_active', true)->get();
        $sampleCategories = SampleCategory::where('is_active', true)->get();
        $parameters = Parameter::where('is_active', true)->get();
        $analises = User::where('role_id', 2)->where('is_active', true)->get();
        return view('test-requests.create', compact('customers', 'sampleCategories', 'parameters', 'analises'));
    }
    public function show($id)
    {
        $testRequest = TestRequest::with(['samples' => fn($q) => $q->with('sampleTestParameters'), 'customer', 'samplingSchedule'])
            ->findOrFail($id);
        return view('test-requests.show', compact('testRequest'));
    }

    public function samplingScheduleCreate($id)
    {
        $testRequest = TestRequest::findOrFail($id);
        return view('test-requests._sampling-schedule-form', compact('testRequest'));
    }

    public function samplingScheduleStore(Request $request, $id)
    {
        $request->validate(['planned_date' => 'required|date', 'location_address' => 'required|string|min:10', 'officer_id' => 'nullable|exists:users,id', 'officer_name' => 'nullable|string']);
        $testRequest = TestRequest::findOrFail($id);
        SamplingSchedule::create(['test_request_id' => $testRequest->id, 'planned_date' => $request->planned_date, 'location_address' => $request->location_address, 'officer_id' => $request->officer_id, 'officer_name' => $request->officer_name, 'status' => 'scheduled', 'notes' => $request->notes]);
        return back()->with('success', 'Jadwal sampling berhasil dibuat.');
    }
}