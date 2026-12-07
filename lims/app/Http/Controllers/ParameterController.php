<?php

namespace App\Http\Controllers;

use App\Models\Parameter;
use Illuminate\Http\Request;
use App\Http\Requests\StoreParameterRequest;
use App\Http\Requests\UpdateParameterRequest;

class ParameterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $parameters = Parameter::orderBy('name')->paginate(10);
        return view('admin.parameters.index', compact('parameters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.parameters.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreParameterRequest $request)
    {
        Parameter::create($request->validated());

        return redirect()->route('admin.parameters.index')
            ->with('success', 'Parameter kimia berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Parameter $parameter)
    {
        return view('admin.parameters.edit', compact('parameter'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateParameterRequest $request, Parameter $parameter)
    {
        $parameter->update($request->validated());

        return redirect()->route('admin.parameters.index')
            ->with('success', 'Parameter kimia berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy(Parameter $parameter)
    {
        $parameter->delete();

        return redirect()->route('admin.parameters.index')
            ->with('success', 'Parameter kimia berhasil dihapus.');
    }
}
