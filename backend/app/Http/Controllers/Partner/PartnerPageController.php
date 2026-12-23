<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Support\PreviewPageRenderer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerPageController extends Controller
{
    public function __construct(public PreviewPageRenderer $renderer) {}

    public function show(Request $request): View
    {
        return $this->renderer->render($request, 'partner');
    }
}
