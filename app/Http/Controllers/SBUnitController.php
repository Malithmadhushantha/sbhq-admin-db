<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SBUnit;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SBUnitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $sbUnits = SBUnit::orderBy('province')->orderBy('unit_code')->get();
        return view('sb-units.index', compact('sbUnits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $provinces = SBUnit::getProvinces();
        return view('sb-units.create', compact('provinces'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'province' => 'required|string|max:255',
            'unit_code' => 'required|string|max:50|unique:sb_units',
            'unit_name_sinhala' => 'required|string|max:255',
            'unit_name_english' => 'required|string|max:255',
            'unit_telephone' => 'required|string|max:15',
            'unit_email' => 'required|email|unique:sb_units',
            'officer_in_charge_rank_name' => 'required|string|max:255',
            'officer_in_charge_telephone' => 'required|string|max:15',
            'under_provincial_oic' => 'required|in:ඔව්,නැත'
        ]);

        SBUnit::create($validated);

        return redirect()->route('sb-units.index')
            ->with('success', 'SB යුනිට් එක සාර්ථකව එකතු කරන ලදි!');
    }

    /**
     * Display the specified resource.
     */
    public function show(SBUnit $sbUnit): View
    {
        return view('sb-units.show', compact('sbUnit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SBUnit $sbUnit): View
    {
        $provinces = SBUnit::getProvinces();
        return view('sb-units.edit', compact('sbUnit', 'provinces'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SBUnit $sbUnit): RedirectResponse
    {
        $validated = $request->validate([
            'province' => 'required|string|max:255',
            'unit_code' => 'required|string|max:50|unique:sb_units,unit_code,' . $sbUnit->id,
            'unit_name_sinhala' => 'required|string|max:255',
            'unit_name_english' => 'required|string|max:255',
            'unit_telephone' => 'required|string|max:15',
            'unit_email' => 'required|email|unique:sb_units,unit_email,' . $sbUnit->id,
            'officer_in_charge_rank_name' => 'required|string|max:255',
            'officer_in_charge_telephone' => 'required|string|max:15',
            'under_provincial_oic' => 'required|in:ඔව්,නැත'
        ]);

        $sbUnit->update($validated);

        return redirect()->route('sb-units.index')
            ->with('success', 'SB යුනිට් තොරතුරු සාර්ථකව යාවත්කාලීන කරන ලදි!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SBUnit $sbUnit): RedirectResponse
    {
        $sbUnit->delete();

        return redirect()->route('sb-units.index')
            ->with('success', 'SB යුනිට් එක සාර්ථකව මකා දමන ලදි!');
    }
}
