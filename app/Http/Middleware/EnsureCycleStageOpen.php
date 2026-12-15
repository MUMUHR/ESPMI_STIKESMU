<?php

namespace App\Http\Middleware;

use App\Services\PeriodContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCycleStageOpen
{
    public function handle(Request $request, Closure $next): Response
    {
        $period = PeriodContext::current();

        if ($period && $period->isLocked() && ! $request->user()?->isAdminLpm()) {
            return back()->with('error', 'Periode akademik ini sudah berstatus Selesai (terkunci) dan tidak dapat diubah.');
        }

        return $next($request);
    }
}
