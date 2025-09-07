<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Technician;
use App\Models\Device;
use App\Models\Client;

class TechnicianController extends Controller
{
    public function index()
    {
        $technicians = Technician::all();
        $clients = Client::all();
        return view('admin.technicians', compact('technicians', 'clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'nullable|email|max:255',
            'phone'            => 'nullable|string|max:255',
            'expertise'        => 'required|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'certifications'   => 'nullable|string|max:255',
            'status'           => 'nullable|in:active,inactive,on_leave',
            'location'         => 'nullable|string|max:255',
            'notes'            => 'nullable|string',
            'registered_on'    => 'nullable|date',
            'received_by'      => 'nullable|string|max:255',
            'position'         => 'nullable|string|max:255',
            'device_id'        => 'nullable|exists:devices,id',
        ]);

        // ✅ Prevent duplicate email
        if ($request->filled('email') && Technician::where('email', $request->email)->exists()) {
            return back()->withErrors(['email' => 'This email is already taken.']);
        }

        $technician = Technician::create($request->only([
            'name', 'email', 'phone', 'expertise', 'experience_years', 'certifications',
            'status', 'location', 'notes', 'registered_on', 'received_by', 'position'
        ]));

        if ($request->filled('device_id')) {
            $device = Device::find($request->input('device_id'));
            if ($device) {
                $device->assigned_technician_id = $technician->id;
                $device->save();
            }
        }

        return response()->json(['success' => true, 'technician_id' => $technician->id]);
    }

    public function dashboard()
    {
        return view('technician.index');
    }

    public function show($id)
    {
        $technician = Technician::findOrFail($id);
        $clients = Client::all();
        return view('admin.technician', compact('technician', 'clients'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:technicians,email,' . $id,
        'phone' => 'required|string|max:20',
        'expertise' => 'nullable|string',
        'experience_years' => 'nullable|integer',
        'certifications' => 'nullable|string',
        'status' => 'nullable|string',
        'location' => 'nullable|string',
        'notes' => 'nullable|string',
        'registered_on' => 'nullable|date',
        'received_by' => 'nullable|string',
        'position' => 'nullable|string',
    ]);

    $technician = Technician::findOrFail($id);
    $technician->update($request->all());

    return redirect()->back()->with('success', 'Technician updated successfully!');
}

    public function registerRepair()
    {
        $clients = Client::all();
        return view('technician.register_repair', compact('clients'));
    }

    public function registerViewData()
    {
        $clients = Client::all();
        return view('technician.register_view_data', compact('clients'));
    }

    public function device()
    {
        $clients = Client::all();
        return view('technician.device', compact('clients'));
    }

    public function technicians()
    {
        $technicians = Technician::all();
        $clients = Client::all();
        return view('technician.index', compact('technicians', 'clients'));
    }

    public function registerDevice()
    {
        $clients = Client::all();
        return view('technician.register_device', compact('clients'));
    }
}
