<?php

namespace App\Http\Controllers;

use App\Models\SampleCategory;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSampleCategoryRequest;
use App\Http\Requests\UpdateSampleCategoryRequest;

class SampleCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = SampleCategory::orderBy('name')->paginate(10);
        return view('admin.sample-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.sample-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSampleCategoryRequest $request)
    {
        SampleCategory::create($request->validated());

        return redirect()->route('admin.sample-categories.index')
            ->with('success', 'Kategori sampel berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SampleCategory $sampleCategory)
    {
        return view('admin.sample-categories.edit', compact('sampleCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSampleCategoryRequest $request, SampleCategory $sampleCategory)
    {
        $sampleCategory->update($request->validated());

        return redirect()->route('admin.sample-categories.index')
            ->with('success', 'Kategori sampel berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy(SampleCategory $sampleCategory)
    {
        $sampleCategory->delete();

        return redirect()->route('admin.sample-categories.index')
            ->with('success', 'Kategori sampel berhasil dihapus.');
    }
}
