<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Artisan;

use App\Http\Controllers\Controller;
class SystemController extends Controller
{
   public function clearCacheStep($type)
{
    $map = [
        'config' => 'config:clear',
        'cache'  => 'cache:clear',
        'route'  => 'route:clear',
        'view'   => 'view:clear',
    ];

    if (!array_key_exists($type, $map)) {
        return response()->json(['status' => false, 'message' => 'Invalid cache type'], 400);
    }

    try {
        \Artisan::call($map[$type]);
        return response()->json([
            'status'  => true,
            'message' => ucfirst($type) . ' cache cleared',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => false,
            'message' => $e->getMessage(),
        ]);
    }
}
}