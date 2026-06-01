<?php

namespace App\Http\Controllers;

class ConfigurationController extends Controller
{
    public function __invoke()
    {
        return view('configuration.index');
    }
}
