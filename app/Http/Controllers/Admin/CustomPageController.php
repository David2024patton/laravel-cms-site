<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class CustomPageController extends Controller
{
    public function edit($id)
    {
        // Log that our custom controller is being called
        \Log::info('CustomPageController::edit called with ID: ' . $id);
        
        // Redirect to page builder instead of showing edit form
        return redirect()->route('admin.page-builder', $id);
    }
}
