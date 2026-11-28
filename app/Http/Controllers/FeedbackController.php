<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeedbackRequest;
use App\Services\FeedbackService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function __invoke(
        FeedbackRequest $request,
        FeedbackService $service
    ): View|RedirectResponse {

        if ($request->isMethod('POST')) {
            $service->create($request->validated());

            return redirect()
                ->route('feedback.index')
                ->with('success', 'Відгук успішно додано!');
        }

        return view('feedback.index', [
            'feedbacks' => $service->latest(10),
        ]);
    }
}