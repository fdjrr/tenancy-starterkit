<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return 'This is your multi-tenant application. The id of the current tenant is '.tenant('id');
    }
}
