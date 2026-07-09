<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agent;

class AgentController extends Controller
{
    public function index()
    {
        return response()->json([
            'agents' => Agent::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'phone', 'whatsapp', 'governorate', 'area', 'notes']),
        ]);
    }
}
