<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PanelController extends Controller
{
    /**
     * Show only the authenticated-session checkpoint for the current phase.
     */
    public function index(): View
    {
        return view('panel.index');
    }
}
