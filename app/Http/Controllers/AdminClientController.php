<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class AdminClientController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('id', 'desc')->paginate(10);
        return view('admin.clients', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'phone' => 'required',
        ]);

        Client::create($request->all());
        return redirect()->back()->with('success', 'Client added successfully!');
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);
        $client->update($request->all());
        return redirect()->back()->with('success', 'Client updated successfully!');
    }

    public function destroy($id)
    {
        Client::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Client deleted successfully!');
    }
    public function checkEmail(Request $request)
    {
        $exists = \App\Models\Client::where('email', $request->email)->exists();
        return response()->json(['exists' => $exists]);
    }

    public function activate($id)
    {
    $client = \App\Models\Client::findOrFail($id);
    $client->status = 'active';
    $client->save();
    return redirect()->back()->with('success', 'Client activated successfully.');
    }

    public function deactivate($id)
    {
    $client = \App\Models\Client::findOrFail($id);
    $client->status = 'inactive';
    $client->save();
    return redirect()->back()->with('success', 'Client deactivated successfully.');
    }

}
