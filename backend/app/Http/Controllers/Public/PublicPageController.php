<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PreviewPageRenderer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function __construct(public PreviewPageRenderer $renderer) {}

    public function show(Request $request): View
    {
        return $this->renderer->render($request, 'public');
    }

    public function demo(): View
    {
        abort_unless(config('frontend.preview') && app()->environment(['local', 'testing']), 404);

        return view('frontend.demo');
    }
}
