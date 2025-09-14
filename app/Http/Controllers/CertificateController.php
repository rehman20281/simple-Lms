<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function download(Certificate $certificate)
    {
        if (auth()->id() !== $certificate->student_id) {
            abort(403);
        }

        $pdf = Pdf::loadView('certificates.template', compact('certificate'));
        
        return $pdf->download('certificate-' . $certificate->certificate_number . '.pdf');
    }
}