<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\FormSubmission;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'services' => Service::query()->count(),
                'portfolio' => Portfolio::query()->count(),
                'blog_posts' => BlogPost::query()->count(),
                'team' => TeamMember::query()->count(),
                'testimonials' => Testimonial::query()->count(),
                'faqs' => Faq::query()->count(),
                'submissions' => FormSubmission::query()->where('is_spam', false)->count(),
                'new_submissions' => FormSubmission::query()->where('status', 'new')->where('is_spam', false)->count(),
            ],
            'recentSubmissions' => FormSubmission::query()->latest()->limit(8)->get(),
        ]);
    }
}
