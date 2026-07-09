<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\StatusPost;

class StatusController extends Controller
{
    public function index()
    {
        if (!AppSetting::value('statuses_enabled', true)) {
            return response()->json(['statuses' => []]);
        }

        $now = now();
        $statuses = StatusPost::where('is_active', true)
            ->where(function ($q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', $now);
            })
            ->latest()
            ->limit(50)
            ->get(['id', 'title', 'body', 'image_url', 'type', 'starts_at', 'expires_at', 'created_at']);

        return response()->json(['statuses' => $statuses]);
    }
}
