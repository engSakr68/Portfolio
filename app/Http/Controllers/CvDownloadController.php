<?php

namespace App\Http\Controllers;

use App\Services\PortfolioContent;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CvDownloadController extends Controller
{
    public function __invoke(PortfolioContent $content): StreamedResponse
    {
        $cv = $content->cv();

        abort_if($cv === null, 404);

        return Storage::disk($cv->disk)->download($cv->path, $cv->downloadName());
    }
}
