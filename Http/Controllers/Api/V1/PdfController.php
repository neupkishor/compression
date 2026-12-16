<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;

class PdfController extends Controller
{
    //invoke
    public function __invoke(Request $request)
    {
        $contact = $request->contact;
        $pdf = \PDF::loadView('pdf', compact('contact'));

        return $pdf->download('contact.pdf');
    }
}
