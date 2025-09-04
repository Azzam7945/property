<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\BaseService;
use Exception;
use Illuminate\Http\Request;

class BaseController extends Controller
{
    protected $service;

    public function __construct(BaseService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return $this->service->index();
    }

    public function create()
    {
        return $this->service->create();
    }

    public function store(Request $request)
    {
        try {
            $this->service->store($request);
            toastr()->success('Data Added Successfully');
            return $this->service->redirectTo();
        } catch (Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        return $this->service->edit($id);
    }

    public function update(Request $request)
    {
        try {
            $id = $request->input('id');
            $this->service->update($request, $id);
            toastr()->success('Data Updated Successfully');
            return $this->service->redirectTo();
        } catch (Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->back();
        }
    }

    public function show($id)
    {
        try {
            return $this->service->show($id);
        } catch (Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        try {
            $this->service->destroy($id);
            toastr()->success('Item Deleted Successfully');
            return $this->service->redirectTo();
        } catch (Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->back();
        }
    }

    public function updateActivation(Request $request)
    {
        try {
            $this->service->updateActivation($request);
            return $this->successResponse('success');
        } catch (Exception $e) {
            return $this->successResponse('error',$e->getMessage());
        }
    }
}
