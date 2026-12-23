<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\PrivateFile;
use App\Services\Shared\PrivateFileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateFileController extends Controller
{
    public function __construct(
        private readonly PrivateFileService $privateFileService,
    ) {}

    public function download(Request $request, PrivateFile $privateFile): StreamedResponse
    {
        abort_unless(
            $this->privateFileService->canDownload($request->user(), $privateFile),
            403,
            'Anda tidak memiliki izin mengakses berkas privat ini.',
        );

        abort_unless(
            Storage::disk($privateFile->disk)->exists($privateFile->storage_key),
            404,
            'Berkas privat tidak ditemukan.',
        );

        return Storage::disk($privateFile->disk)->download(
            $privateFile->storage_key,
            $privateFile->original_name,
            ['Content-Type' => $privateFile->mime_type],
        );
    }
}
