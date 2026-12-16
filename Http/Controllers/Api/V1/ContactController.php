<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    public function store(ContactRequest $request)
    {
        $request = Contact::create($request->validated());

        if ($request) {
            return response()->json(['message' => 'Success']);
        }

        return response()->json(['message' => 'Error']);

    }
}
