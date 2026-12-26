<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\FormSubmissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CallbackController extends Controller
{
    public function __construct(private FormSubmissionService $forms) {}

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:60'],
            'messenger' => ['required', 'string', Rule::in(['telegram', 'whatsapp', 'viber'])],
            'consent_privacy' => ['accepted'],
            'page_url' => ['nullable', 'string', 'max:500'],
            'website_url' => ['nullable', 'string', 'max:200'],
            'fax_number' => ['nullable', 'string', 'max:200'],
        ]);

        $spam = $this->forms->honeypotTriggered($data);
        $this->forms->store('callback', $data, $request, $spam, $spam ? 'honeypot' : null);

        return response()->json([
            'ok' => true,
            'message' => 'Thanks — we will contact you on your chosen messenger.',
        ]);
    }
}
