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

            if (!auth()->check()) {
                return redirect()->route('login');
            }

            $user = auth()->user();

            $service->create([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'message' => $request->validated('message'),
            ]);

            return redirect()
                ->route('feedback.index')
                ->with('success', 'Відгук успішно додано!');
        }

        return view('feedback.index', [
            'feedbacks' => $service->latest(10),
        ]);
    }
}
