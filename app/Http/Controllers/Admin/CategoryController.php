<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends BaseController
{
    public function __construct()
    {
        $modelName = 'PropertyCategory';
        $redirectRoute = 'category.index';
        $viewPath = 'admin.categories.';
        $this->service = new CategoryService($modelName, $redirectRoute, $viewPath);
    }
}
