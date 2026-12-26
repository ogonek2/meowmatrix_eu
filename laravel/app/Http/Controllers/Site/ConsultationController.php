<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\FormSubmissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ConsultationController extends Controller
{
    public function __construct(private FormSubmissionService $forms) {}

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'message' => ['nullable', 'string', 'max:1000'],
            'name' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:60'],
            'company' => ['nullable', 'string', 'max:190'],
            'interest' => ['nullable', 'string', 'max:190'],
            'consent_privacy' => ['accepted'],
            'consent_marketing' => ['nullable', 'boolean'],
            'page_url' => ['nullable', 'string', 'max:500'],
            'website_url' => ['nullable', 'string', 'max:200'],
            'fax_number' => ['nullable', 'string', 'max:200'],
        ]);

        // Compact modal only collects email (+ optional message). Keep a readable name for admin/Telegram.
        if (empty($data['name'])) {
            $local = Str::before((string) $data['email'], '@');
            $data['name'] = $local !== '' ? Str::limit($local, 80, '') : 'Contact';
        }

        $spam = $this->forms->honeypotTriggered($data);
        $this->forms->store('consultation', $data, $request, $spam, $spam ? 'honeypot' : null);

        return response()->json([
            'ok' => true,
            'message' => 'Thanks — we will reply shortly.',
        ]);
    }
}
