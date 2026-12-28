<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Support\CmsLocale;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

trait HandlesCmsTranslations
{
    protected function cmsLocale(): string
    {
        return CmsLocale::get();
    }

    protected function prepareForForm(Model $model): Model
    {
        if (CmsLocale::isBase()) {
            return $model;
        }

        return $model->applyLocale($this->cmsLocale());
    }

    /**
     * @param  list<string>  $keys
     * @return array<string, mixed>
     */
    protected function translationPayload(Request $request, array $keys): array
    {
        $payload = [];
        foreach ($keys as $key) {
            if ($request->has($key)) {
                $payload[$key] = $request->input($key);
            }
        }

        return $payload;
    }

    protected function mustCreateInEnglish(): RedirectResponse
    {
        return back()
            ->withInput()
            ->withErrors([
                'locale' => 'Create new content in English first, then switch language to add translations.',
            ]);
    }

    protected function localeFlash(string $message): string
    {
        if (CmsLocale::isBase()) {
            return $message;
        }

        return $message.' ('.CmsLocale::label().' translation)';
    }
}