<?php

namespace App\Services;

use App\Models\Feedback;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FeedbackService
{
    public function create(array $data): Feedback
    {
        return Feedback::query()->create($data);
    }

    public function latest(int $limit = 10): LengthAwarePaginator
    {
        return Feedback::query()
            ->with('user')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($limit);
    }
}
