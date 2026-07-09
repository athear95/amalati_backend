<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;

class LegalController extends Controller
{
    public function pages()
    {
        return response()->json([
            'about_app' => AppSetting::value('about_app', ''),
            'terms_text' => AppSetting::value('terms_text', ''),
            'privacy_text' => AppSetting::value('privacy_text', ''),
            'delete_account_text' => AppSetting::value('delete_account_text', ''),
            'links' => [
                'support_whatsapp' => AppSetting::value('support_whatsapp', ''),
                'facebook_url' => AppSetting::value('facebook_url', ''),
                'instagram_url' => AppSetting::value('instagram_url', ''),
                'website_url' => AppSetting::value('website_url', ''),
            ],
            'maintenance' => [
                'enabled' => (bool) AppSetting::value('maintenance_mode', false),
                'message' => AppSetting::value('maintenance_message', ''),
            ],
        ]);
    }
}
