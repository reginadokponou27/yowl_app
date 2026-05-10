<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Mail\ContactResponseMail;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;


class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Contact::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContactRequest $request)
    {
        $contact = $request->user()->contacts()->create($request->validated());
        return response()->json($contact, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        return $contact;
    }

     /**
     * Update the specified resource in storage.
     */
    public function update(ContactRequest $request, Contact $contact)
    {
        $validatedData = $request->validated();
        if (isset($validatedData['response'])) {
            Mail::to($contact->email)->send(
                new ContactResponseMail($contact->name, $validatedData['response'])
            );

            $contact->status = 'answered';
            $contact->save();

            unset($validatedData['response']);
        }

        $contact->update($validatedData);

        return response()->json([
            'message' => 'Contact updated and response sent successfully',
            'contact' => $contact
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return response()->noContent(); // Statut 204
    }
}
