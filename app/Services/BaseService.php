<?php

namespace App\Services;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Helpers\FileHelper;
use Illuminate\Support\Facades\File;

class BaseService
{
    protected $model;
    protected $modelName;
    protected $redirectRoute;
    protected $viewPath;

    public function __construct($modelName, $redirectRoute = null, $viewPath = null)
    {
        $this->modelName = $modelName;
        $this->model = app("App\Models\\" . $modelName);
        $this->redirectRoute = $redirectRoute;
        $this->viewPath = $viewPath;
    }

    public function redirectTo()
    {
        return redirect()->route($this->redirectRoute);
    }

    public function index()
    {
        $data = method_exists($this->model, 'indexData') ? $this->model->indexData() : $this->model->latest()->get();
        return view($this->viewPath . 'index', compact('data'));
    }
    
    public function create()
    {
        $data = method_exists($this->model, 'createData') ? $this->model->createData() : null;
        return view($this->viewPath . 'create', compact('data'));
    }

    public function store(Request $request) 
    {
        $data = $request->all();
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        if ($request->has('image')) {
            $data['image'] = FileHelper::upload($this->modelName, $request->file('image'));
        }
        if ($request->has('attachment')) {
            $data['attachment'] = FileHelper::upload($this->modelName, $request->file('attachment'));

        }
        $this->model->create($data);
    }

    public function edit($id)
    {
        $data = method_exists($this->model, 'editData') ? $this->model->editData($id) : $this->model->find($id);
        if (!$data) {
            throw new Exception('Page Not Found!');
        }
        return view($this->viewPath . 'edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $item = $this->model->find($id);
        if (!$item) {
            throw new Exception('Page Not Found!');
        }
        if ($request->has('image')) {
            $data['image'] = FileHelper::update($this->modelName, $request->file('image'), $item->image);
        }
        if ($request->has('attachment')) {
            $data['attachment'] = FileHelper::upload($this->modelName, $request->file('attachment'));

        }   
        $item->update($data);
    }

    public function show($id)
    {
        $data = method_exists($this->model, 'showData') ? $this->model->showData($id) : $this->model->find($id);
        if (!$data) {
            throw new Exception('No item to show');
        }
        return view($this->viewPath . 'show', compact('data'));
    }

    public function destroy($id)
    {
        $item = $this->model->find($id);
        if (!$item) {
            throw new Exception('Item Not Found!');
        }
        if ($item->image) {
            File::delete($item->image);
        }
        $item->delete();
    }

    public function updateActivation($request)
    {
       
        $item = $this->model->find($request['id']);
        $item->is_active = !$item->is_active;
        $item->save();
        return response()->json('success');
    }
}
