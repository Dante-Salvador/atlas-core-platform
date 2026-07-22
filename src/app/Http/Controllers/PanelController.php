<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PanelController extends Controller
{
    /**
     * Show the visual-only administrative navigation shell.
     */
    public function index(): View
    {
        return view('panel.index');
    }

    /**
     * Show the visual-only operational shell preview.
     */
    public function operationalDemo(): View
    {
        return view('panel.operational');
    }
}
