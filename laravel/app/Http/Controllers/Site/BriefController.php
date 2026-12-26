<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\FormSubmissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BriefController extends Controller
{
    public function __construct(private FormSubmissionService $forms) {}

    public function show(): View
    {
        return view('site.brief', [
            'seo' => [
                'title' => __('Project Brief Form | Technical Specification Intake'),
                'description' => __('Fill out the MEOWMATRIX project brief to start your technical specification, analysis, and delivery plan.'),
                'canonical' => '/brief',
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:60'],
            'company' => ['nullable', 'string', 'max:190'],
            'project_name' => ['nullable', 'string', 'max:190'],
            'project_type' => ['nullable', 'string', 'max:190'],
            'audience' => ['nullable', 'string', 'max:2000'],
            'features' => ['nullable', 'string', 'max:5000'],
            'design_notes' => ['nullable', 'string', 'max:5000'],
            'budget' => ['nullable', 'string', 'max:120'],
            'timeline' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:5000'],
            'consent_privacy' => ['accepted'],
            'consent_marketing' => ['nullable', 'boolean'],
            'page_url' => ['nullable', 'string', 'max:500'],
            'website_url' => ['nullable', 'string', 'max:200'],
            'fax_number' => ['nullable', 'string', 'max:200'],
        ]);

        $spam = $this->forms->honeypotTriggered($data);
        $this->forms->store('brief', $data, $request, $spam, $spam ? 'honeypot' : null);

        return response()->json([
            'ok' => true,
            'message' => "Thanks — we've saved your brief and will follow up soon.",
        ]);
    }
}
