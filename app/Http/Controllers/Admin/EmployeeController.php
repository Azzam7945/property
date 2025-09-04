<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\EmployeeService;

class EmployeeController extends BaseController
{
   public function __construct()
    {

        $modelName = 'User';
        $redirectRoute = 'employee.index';
        $viewPath = 'admin.employees.';

        $this->service = new EmployeeService($modelName, $redirectRoute, $viewPath);
    }
    public function getEmployees(){
        $data = User::where('role','admin')->get();
        return view('admin.employees.index',compact('data'));
    }
}
