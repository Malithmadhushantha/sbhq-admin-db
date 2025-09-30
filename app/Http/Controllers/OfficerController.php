<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Officer;
use App\Models\PoliceRank;
use App\Models\BranchList;
use App\Models\Barracks;
use App\Models\PoliceQuarters;

class OfficerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Officer::with(['policeRank', 'branch', 'barracks']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('office_number', 'like', "%{$search}%")
                  ->orWhere('name_with_initials_sinhala', 'like', "%{$search}%")
                  ->orWhere('full_name_sinhala', 'like', "%{$search}%")
                  ->orWhere('national_id', 'like', "%{$search}%");
            });
        }

        // Filter by rank
        if ($request->filled('rank_filter')) {
            $query->where('police_rank_id', $request->rank_filter);
        }

        // Filter by location
        if ($request->filled('location_filter')) {
            $query->where('attached_location', $request->location_filter);
        }

        // Filter by branch
        if ($request->filled('branch_filter')) {
            $query->where('branch_id', $request->branch_filter);
        }

        // Filter by officer status
        if ($request->filled('officer_status_filter')) {
            $query->where('officer_status', $request->officer_status_filter);
        }

        // Filter by availability status
        if ($request->filled('availability_filter')) {
            $query->where('officer_availability_status', $request->availability_filter);
        }

        $officers = $query->paginate(15);

        // Get filter options
        $ranks = PoliceRank::orderBy('rank_order')->get();
        $branches = BranchList::all();
        $locations = Officer::select('attached_location')->distinct()->pluck('attached_location');

        return view('officers.index', compact('officers', 'ranks', 'branches', 'locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ranks = PoliceRank::orderBy('rank_order')->get();
        $branches = BranchList::all();
        $barracks = Barracks::all();
        $quarters = PoliceQuarters::all();

        return view('officers.create', compact('ranks', 'branches', 'barracks', 'quarters'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'police_rank_id' => 'required|exists:police_ranks,id',
            'office_number' => 'required|unique:officers,office_number',
            'full_name_sinhala' => 'required|string|max:255',
            'name_with_initials_sinhala' => 'required|string|max:255',
            'attached_location' => 'required|string',
            'branch_id' => 'required|exists:branches_list,id',
            'attached_duty' => 'required|string',
            'whatsapp_number' => 'required|string',
            'mobile_number' => 'required|string',
            'email_address' => 'required|email',
            'permanent_address' => 'required|string',
            'permanent_address_police_division' => 'required|string',
            'temporary_address' => 'required|string',
            'temporary_address_police_division' => 'required|string',
            'duty_reporting_from' => 'required|string',
            'barracks_id' => 'nullable|exists:barracks,id|required_if:duty_reporting_from,තනිකඩ භට නිවාසයේ සිට',
            'quarters_id' => 'nullable|exists:police_quarters_list,id|required_if:duty_reporting_from,නිල නිවාසයේ සිට',
            'duty_status' => 'required|string',
            'availability_for_other_duty' => 'required|string',
            'date_of_birth' => 'required|date',
            'national_id' => 'required|string|unique:officers,national_id',
            'service_joining_date' => 'required|date',
            'police_id_number' => 'required|string|unique:officers,police_id_number',
            'academic_status' => 'required|string',
            'marital_status' => 'required|string',
            'ethnicity' => 'required|string',
            'religion' => 'required|string',
            'blood_type' => 'required|string',
            'officer_status' => 'required|string',
            'officer_availability_status' => 'required|string',
            'widow_orphan_number' => 'nullable|string',
            'other_notes' => 'nullable|string',
            'special_bureau_attachment_date' => 'nullable|date',
            'special_bureau_hq_attachment_date' => 'nullable|date',
            'branch_attachment_date' => 'nullable|date',
            'current_rank_date' => 'nullable|date',
            'service_confirmation_date' => 'nullable|date|required_if:academic_status,සේවය ස්ථිරයි',
        ]);

        Officer::create($validatedData);

        return redirect()->route('officers.index')->with('success', 'නිලධාරියා සාර්ථකව එකතු කරන ලදි.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Officer $officer)
    {
        $officer->load(['policeRank', 'branch', 'barracks', 'quarters']);
        return view('officers.show', compact('officer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Officer $officer)
    {
        $ranks = PoliceRank::orderBy('rank_order')->get();
        $branches = BranchList::all();
        $barracks = Barracks::all();
        $quarters = PoliceQuarters::all();

        return view('officers.edit', compact('officer', 'ranks', 'branches', 'barracks', 'quarters'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Officer $officer)
    {
        $validatedData = $request->validate([
            'police_rank_id' => 'required|exists:police_ranks,id',
            'office_number' => 'required|unique:officers,office_number,' . $officer->id,
            'full_name_sinhala' => 'required|string|max:255',
            'name_with_initials_sinhala' => 'required|string|max:255',
            'attached_location' => 'required|string',
            'branch_id' => 'required|exists:branches_list,id',
            'attached_duty' => 'required|string',
            'whatsapp_number' => 'required|string',
            'mobile_number' => 'required|string',
            'email_address' => 'required|email',
            'permanent_address' => 'required|string',
            'permanent_address_police_division' => 'required|string',
            'temporary_address' => 'required|string',
            'temporary_address_police_division' => 'required|string',
            'duty_reporting_from' => 'required|string',
            'barracks_id' => 'nullable|exists:barracks,id|required_if:duty_reporting_from,තනිකඩ භට නිවාසයේ සිට',
            'quarters_id' => 'nullable|exists:police_quarters_list,id|required_if:duty_reporting_from,නිල නිවාසයේ සිට',
            'duty_status' => 'required|string',
            'availability_for_other_duty' => 'required|string',
            'date_of_birth' => 'required|date',
            'national_id' => 'required|string|unique:officers,national_id,' . $officer->id,
            'service_joining_date' => 'required|date',
            'police_id_number' => 'required|string|unique:officers,police_id_number,' . $officer->id,
            'academic_status' => 'required|string',
            'marital_status' => 'required|string',
            'ethnicity' => 'required|string',
            'religion' => 'required|string',
            'blood_type' => 'required|string',
            'officer_status' => 'required|string',
            'officer_availability_status' => 'required|string',
            'widow_orphan_number' => 'nullable|string',
            'other_notes' => 'nullable|string',
            'special_bureau_attachment_date' => 'nullable|date',
            'special_bureau_hq_attachment_date' => 'nullable|date',
            'branch_attachment_date' => 'nullable|date',
            'current_rank_date' => 'nullable|date',
            'service_confirmation_date' => 'nullable|date|required_if:academic_status,සේවය ස්ථිරයි',
        ]);

        $officer->update($validatedData);

        return redirect()->route('officers.show', $officer)->with('success', 'නිලධාරී තොරතුරු සාර්ථකව යාවත්කාලීන කරන ලදි.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
