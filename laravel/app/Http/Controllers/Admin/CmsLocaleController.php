<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CmsLocale;
use Illuminate\Http\RedirectResponse;

class CmsLocaleController extends Controller
{
    public function __invoke(string $locale): RedirectResponse
    {
        if (CmsLocale::isValid($locale)) {
            CmsLocale::set($locale);
        }

        return back();
    }
}