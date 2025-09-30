<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BranchList;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class BranchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $branches = BranchList::withCount('officers')->get();
        return view('branches.index', compact('branches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('branches.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'branch_name_sinhala' => 'required|string|max:255',
            'branch_name' => 'required|string|max:255|unique:branches_list',
            'branch_location_sinhala' => 'required|string|max:255',
            'branch_location_english' => 'required|string|max:255',
            'branch_code' => 'required|string|max:50|unique:branches_list',
            'branch_email' => 'required|email|unique:branches_list',
            'branch_telephone' => 'required|string|max:15'
        ]);

        BranchList::create($validated);

        return redirect()->route('branches.index')
            ->with('success', 'අංශය සාර්ථකව එකතු කරන ලදි!');
    }

    /**
     * Display the specified resource.
     */
    public function show(BranchList $branch): View
    {
        $branch->load('officers.policeRank');
        return view('branches.show', compact('branch'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BranchList $branch): View
    {
        return view('branches.edit', compact('branch'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BranchList $branch): RedirectResponse
    {
        $validated = $request->validate([
            'branch_name_sinhala' => 'required|string|max:255',
            'branch_name' => 'required|string|max:255|unique:branches_list,branch_name,' . $branch->id,
            'branch_location_sinhala' => 'required|string|max:255',
            'branch_location_english' => 'required|string|max:255',
            'branch_code' => 'required|string|max:50|unique:branches_list,branch_code,' . $branch->id,
            'branch_email' => 'required|email|unique:branches_list,branch_email,' . $branch->id,
            'branch_telephone' => 'required|string|max:15'
        ]);

        $branch->update($validated);

        return redirect()->route('branches.index')
            ->with('success', 'අංශ තොරතුරු සාර්ථකව යාවත්කාලීන කරන ලදි!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BranchList $branch): RedirectResponse
    {
        // Check if branch has officers assigned
        if ($branch->officers()->count() > 0) {
            return redirect()->route('branches.index')
                ->with('error', 'මෙම අංශයට නිලධාරින් අනුයුක්ත වී ඇති බැවින් මකා දැමිය නොහැක!');
        }

        $branch->delete();

        return redirect()->route('branches.index')
            ->with('success', 'අංශය සාර්ථකව මකා දමන ලදි!');
    }
}
