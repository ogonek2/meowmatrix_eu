<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FormSubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $query = FormSubmission::query()->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }
        if ($request->boolean('spam')) {
            $query->where('is_spam', true);
        } else {
            $query->where('is_spam', false);
        }

        return view('admin.submissions.index', [
            'items' => $query->paginate(30)->withQueryString(),
        ]);
    }

    public function show(FormSubmission $submission): View
    {
        return view('admin.submissions.show', compact('submission'));
    }

    public function markReviewed(FormSubmission $submission): RedirectResponse
    {
        $submission->update(['status' => 'reviewed']);

        return back()->with('status', 'Marked as reviewed.');
    }
}
