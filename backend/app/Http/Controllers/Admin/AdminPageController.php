<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\PreviewPageRenderer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPageController extends Controller
{
    public function __construct(public PreviewPageRenderer $renderer) {}

    public function show(Request $request): View
    {
        return $this->renderer->render($request, 'admin');
    }
}
