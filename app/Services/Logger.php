<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class Logger
{
    public static function debug(String $message, Array $context = [])
    {
        $action = __FUNCTION__;
        self::store($action, $message, $context);
    }

    public static function info(String $message, Array $context = [])
    {
        $action = __FUNCTION__;
        self::store($action, $message, $context);
    }

    public static function notice(String $message, Array $context = [])
    {
        $action = __FUNCTION__;
        self::store($action, $message, $context);
    }

    public static function warning(String $message, Array $context = [])
    {
        $action = __FUNCTION__;
        self::store($action, $message, $context);
    }

    public static function error(String $message, Array $context = [])
    {
        $action = __FUNCTION__;
        self::store($action, $message, $context);
    }

    public static function critical(String $message, Array $context = [])
    {
        $action = __FUNCTION__;
        self::store($action, $message, $context);
    }

    public static function alert(String $message, Array $context = [])
    {
        $action = __FUNCTION__;
        self::store($action, $message, $context);
    }

    public static function emergency(String $message, Array $context = [])
    {
        $action = __FUNCTION__;
        self::store($action, $message, $context);
    }

    public static function store($action, $message, $context)
    {
        $user = Auth::user();
        $method = debug_backtrace()[2]['class']."::".debug_backtrace()[2]['function'];
        if($user) {
            Log::$action("User {$user->id} ({$user->email}) | {$method} | {$message}", array_merge($context, ['ip' => request()->ip()]));
        } else {
            Log::$action("IP " . request()->ip() . " | {$method} | {$message}", [$context]);
        }
    }
}
