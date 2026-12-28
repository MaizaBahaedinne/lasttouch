<?php

namespace App\Support;

use App\Models\Invoice;
use App\Models\Quote;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use Mpdf\Mpdf;

class Pdf
{
    public static function make(Quote|Invoice $document): string
    {
        $before = App::getLocale();
        App::setLocale($document->locale());
        try {
            $html = view('documents.pdf', ['document' => $document, 'invoice' => $document instanceof Invoice])->render();
            $rtl = in_array(App::getLocale(), config('company.rtl_locales'));
        } finally {
            App::setLocale($before);
        }

        File::ensureDirectoryExists($temp = storage_path('framework/mpdf'));
        $pdf = new Mpdf([
            'tempDir' => $temp, 'format' => 'A4', 'margin_top' => 16, 'margin_bottom' => 27, 'margin_left' => 16, 'margin_right' => 16, 'margin_footer' => 10,
            'fontDir' => [resource_path('fonts')],
            'fontdata' => ['alexandria' => ['R' => 'Alexandria-400.ttf', 'B' => 'Alexandria-700.ttf', 'useOTL' => 0xFF, 'useKashida' => 0]],
            'default_font' => 'alexandria',
        ]);
        $pdf->SetDirectionality($rtl ? 'rtl' : 'ltr');
        $pdf->SetTitle($document->number ?? $document->title);
        $pdf->SetAuthor(config('company.name'));
        $pdf->WriteHTML($html);

        return $pdf->OutputBinaryData();
    }

    public static function name(Quote|Invoice $document): string
    {
        return ($document->number ?? 'DRAFT-'.$document->id).'.pdf';
    }
}
