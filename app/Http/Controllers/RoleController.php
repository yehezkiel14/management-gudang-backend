<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use App\Http\Resources\RoleResource;
use App\Services\RoleService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    //

    private $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    public function index()
    {
        $fields = ['id', 'name'];

        $roles = $this->roleService->getAll($fields);

        return response()->json(RoleResource::collection($roles));
    }

    public function show($id)
    {
        try {
            $fields = ['id', 'name'];

            $role = $this->roleService->getById($id, $fields);

            return response()->json(new RoleResource($role));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Role not found'
            ], 404);
        }
        
    }

    public function store(RoleRequest $request)
    {
        $role = $this->roleService->create($request->validated());

        return response()->json(new RoleResource($role), 201);
    }

    public function update(RoleRequest $request, $id)
    {
        $role = $this->roleService->update($id, $request->validated());

        return response()->json(new RoleResource($role));
    }

    public function destroy($id)
    {
        $this->roleService->delete($id);

        return response()->json(['message' => 'Role deleted successfully.']);
    }
}
