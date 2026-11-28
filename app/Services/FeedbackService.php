<?php

namespace App\Services;

use App\Models\Feedback;
use Illuminate\Database\Eloquent\Collection;

class FeedbackService
{
    public function create(array $data): Feedback
    {
        return Feedback::query()->create($data);
    }

    public function latest(int $limit = 10): Collection
    {
        return Feedback::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }
}