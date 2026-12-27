<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Quote;
use App\Support\Pdf;
use Illuminate\Http\Response;

/** PDF ouvert avec un lien signe (admin, e-mail ou WhatsApp). */
class DocumentController extends Controller
{
    public function __invoke(string $type, int $id): Response
    {
        $document = ($type === 'quote' ? Quote::class : Invoice::class)::with('client')->findOrFail($id);

        return response(Pdf::make($document), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.Pdf::name($document).'"',
            'Cache-Control' => 'private, no-store',
            'X-Robots-Tag' => 'noindex',
        ]);
    }
}
