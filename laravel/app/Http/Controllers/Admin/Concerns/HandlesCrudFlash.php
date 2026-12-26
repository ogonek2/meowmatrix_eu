<?php

namespace App\Http\Controllers\Admin\Concerns;

trait HandlesCrudFlash
{
    protected function saved(string $label = 'Saved.'): \Illuminate\Http\RedirectResponse
    {
        return back()->with('status', $label);
    }
}
