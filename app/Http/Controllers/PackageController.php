<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Display a listing of packages
     */
    public function index()
    {
        $packages = Package::orderBy('sort_order')->get();

        return view('admin.packages.index', compact('packages'));
    }

    /**
     * Show the form for creating a new package
     */
    public function create()
    {
        return view('admin.packages.create');
    }

    /**
     * Store a newly created package
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'download_speed' => 'nullable|string|max:20',
            'upload_speed' => 'nullable|string|max:20',
            'data_limit' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ]);

        Package::create($validated);

        return redirect()
            ->route('packages.index')
            ->with('success', 'تم إضافة الباقة بنجاح');
    }

    /**
     * Display the specified package
     */
    public function show(Package $package)
    {
        $package->load('subscribers');

        return view('admin.packages.show', compact('package'));
    }

    /**
     * Show the form for editing package
     */
    public function edit(Package $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    /**
     * Update the specified package
     */
    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'download_speed' => 'nullable|string|max:20',
            'upload_speed' => 'nullable|string|max:20',
            'data_limit' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $package->update($validated);

        return redirect()
            ->route('packages.index')
            ->with('success', 'تم تحديث الباقة بنجاح');
    }

    /**
     * Delete package
     */
    public function destroy(Package $package)
    {
        // Check if package has subscribers
        if ($package->subscribers()->count() > 0) {
            return redirect()
                ->back()
                ->with('error', 'لا يمكن حذف الباقة لأنها مرتبطة بمشتركين');
        }

        $package->delete();

        return redirect()
            ->route('packages.index')
            ->with('success', 'تم حذف الباقة بنجاح');
    }
}
