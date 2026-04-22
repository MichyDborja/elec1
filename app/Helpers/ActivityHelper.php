<?php

namespace App\Helpers;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

class ActivityHelper
{
    public static function log($action, $module, $description): void
    {
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'module' => $module,
                'description' => $description,
            ]);
        }
    }
}