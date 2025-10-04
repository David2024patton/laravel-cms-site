<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectEditToPageBuilder
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if this is an edit request for page-resource
        if ($request->is('admin/resource/page-resource/form-page/*')) {
            $id = $request->route('id');
            if ($id) {
                return redirect()->route('admin.page-builder', $id);
            }
        }
        
        return $next($request);
    }
}
