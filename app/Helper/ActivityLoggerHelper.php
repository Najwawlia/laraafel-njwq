<?php

namespace App\Helpers;

use Illuminate\Http\Request;
use App\Models\ActyvityLogger;
use Illuminate\Support\Facades\Auth;

class ActivityLoggerHelper
{
    public static function log(
        ?string $model = null,
        ?int $model_id = null,
        ?string $action = null,
        ?string $old = null,
        ?string $new = null
    ) {
        $request = request();

        ActyvityLogger::create([
            "user_id" => Auth::id() ?: null,
            "role" => Auth::check() ? Auth::user()->role : "guest",
            "ip_address" => $request->ip() ?: null,
            "user_agent" => $request->userAgent() ?: null,
            "url" => $request->fullUrl() ?: null,
            "model" => $model,
            "model_id" => $model_id,
            "action" => $action,
            "old_values" => $old ? json_encode($old) : null,
            "new_values" => $new ? json_encode($new) : null,
        ]);
    }
}