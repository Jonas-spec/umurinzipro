<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Activity;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Events\ActivityCreated;

class ContactController extends Controller
{
    /**
     * Show the contact form page (frontend).
     */
    public function index()
    {
        return view('contact'); // Public contact form page
    }

    /**
     * Handle contact form submission.
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|min:3|max:255',
            'email'        => 'required|email|max:255',
            'country_code' => 'nullable|string|max:10',
            'phone'        => 'nullable|string|max:20',
            'subject'      => 'required|string|min:3|max:255',
            'message'      => 'required|string|min:10',
        ]);

        $contact = Contact::create($validated);

        // Log activity
        $activity = Activity::create([
            'message' => 'New contact submitted by: ' . $contact->name,
            'icon'    => 'fas fa-envelope',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }

    /**
     * Show all contacts in admin panel with pagination.
     */
    public function showContacts()
    {
        $contacts = Contact::latest()->paginate(10);
        return view('admin.contacts.index', compact('contacts'));
    }

    /**
     * Show the reply form for a specific contact message.
     */
    public function reply($id)
    {
        $contact = Contact::findOrFail($id);
        return view('admin.reply', compact('contact'));
    }

    /**
     * Send the reply to the contact by email and create a system message & notification.
     */
   public function sendReply(Request $request, $id)
{
    // Validate input
    $validated = $request->validate([
        'reply_message' => 'required|string',
    ]);

    // Make sure the contact exists
    $contact = Contact::findOrFail($id);

    // Create message
    $message = Message::create([
        'sender_id'   => auth()->id(),
        'receiver_id' => $contact->id,   // now this references contact
        'message'     => $validated['reply_message'],
    ]);

    // Optional: notification logic here

    return back()->with('success', 'Reply sent successfully!');
}


    /**
     * Delete a contact message.
     */
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        // Log activity
        $activity = Activity::create([
            'message' => 'Contact deleted: ' . $contact->name,
            'icon'    => 'fas fa-trash',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return redirect()->route('contacts.index')->with('success', 'Contact deleted successfully.');
    }
}
