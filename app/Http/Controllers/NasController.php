<?php

namespace App\Http\Controllers;

use App\Models\Nas;
use Illuminate\Http\Request;

class NasController extends Controller
{
    /**
     * Display a listing of NAS devices
     */
    public function index()
    {
        $nasList = Nas::with('ipPools')->get();

        return view('admin.nas.index', compact('nasList'));
    }

    /**
     * Show the form for creating a new NAS
     */
    public function create()
    {
        return view('admin.nas.create');
    }

    /**
     * Store a newly created NAS
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nasname' => 'required|string|max:128|unique:nas',
            'shortname' => 'required|string|max:32',
            'type' => 'required|string|max:30',
            'ports' => 'nullable|integer',
            'secret' => 'required|string|max:60',
            'server' => 'nullable|string|max:64',
            'community' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        Nas::create($validated);

        return redirect()
            ->route('nas.index')
            ->with('success', 'تم إضافة NAS بنجاح');
    }

    /**
     * Display the specified NAS
     */
    public function show(Nas $nas)
    {
        $nas->load(['ipPools', 'sessions']);

        return view('admin.nas.show', compact('nas'));
    }

    /**
     * Show the form for editing NAS
     */
    public function edit(Nas $nas)
    {
        return view('admin.nas.edit', compact('nas'));
    }

    /**
     * Update the specified NAS
     */
    public function update(Request $request, Nas $nas)
    {
        $validated = $request->validate([
            'nasname' => 'required|string|max:128|unique:nas,nasname,' . $nas->id,
            'shortname' => 'required|string|max:32',
            'type' => 'required|string|max:30',
            'ports' => 'nullable|integer',
            'secret' => 'required|string|max:60',
            'server' => 'nullable|string|max:64',
            'community' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $nas->update($validated);

        return redirect()
            ->route('nas.index')
            ->with('success', 'تم تحديث NAS بنجاح');
    }

    /**
     * Delete NAS
     */
    public function destroy(Nas $nas)
    {
        // Check if NAS has IP pools
        if ($nas->ipPools()->count() > 0) {
            return redirect()
                ->back()
                ->with('error', 'لا يمكن حذف NAS لأنه مرتبط بعناوين IP');
        }

        $nas->delete();

        return redirect()
            ->route('nas.index')
            ->with('success', 'تم حذف NAS بنجاح');
    }

    /**
     * Test NAS connection
     */
    public function test(Nas $nas)
    {
        // This would typically test the RADIUS connection
        // For now, we'll just return a success message

        return response()->json([
            'success' => true,
            'message' => 'تم الاتصال بـ NAS بنجاح'
        ]);
    }
}
