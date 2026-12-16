<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Support\Facades\View;

abstract class Controller
{
    public function __construct()
    {
        View::share(
            'sidebarCategories',
            Category::whereNull('parent_id')->orderBy('name')->get()
        );
    }
}