<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExampleController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = [
            ['id' => 1, 'name' => 'Item 1', 'description' => 'Description for item 1'],
            ['id' => 2, 'name' => 'Item 2', 'description' => 'Description for item 2'],
            ['id' => 3, 'name' => 'Item 3', 'description' => 'Description for item 3'],
        ];

        return $this->successResponse($data, 'Data retrieved successfully');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $data = [
            'id' => 4,
            'name' => $request->name,
            'description' => $request->description,
        ];

        return $this->createdResponse($data, 'Resource created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        // Simulasi data
        if ($id > 3) {
            return $this->notFoundResponse('Item not found');
        }

        $data = [
            'id' => $id,
            'name' => "Item $id",
            'description' => "Description for item $id",
        ];

        return $this->successResponse($data, 'Data retrieved successfully');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        if ($id > 3) {
            return $this->notFoundResponse('Item not found');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $data = [
            'id' => $id,
            'name' => $request->name ?? "Item $id",
            'description' => $request->description ?? "Description for item $id",
        ];

        return $this->successResponse($data, 'Resource updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        if ($id > 3) {
            return $this->notFoundResponse('Item not found');
        }

        return $this->successResponse(null, 'Resource deleted successfully');
    }

    /**
     * Example of paginated response
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function paginated(Request $request)
    {
        // Simulasi data dengan pagination
        $items = collect([
            ['id' => 1, 'name' => 'Item 1', 'description' => 'Description for item 1'],
            ['id' => 2, 'name' => 'Item 2', 'description' => 'Description for item 2'],
            ['id' => 3, 'name' => 'Item 3', 'description' => 'Description for item 3'],
            ['id' => 4, 'name' => 'Item 4', 'description' => 'Description for item 4'],
            ['id' => 5, 'name' => 'Item 5', 'description' => 'Description for item 5'],
        ]);

        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 2);

        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $items->forPage($page, $perPage),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return $this->paginatedResponse($paginator, 'Paginated data retrieved successfully');
    }

    /**
     * Example of error response
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function error()
    {
        return $this->errorResponse('This is an example error message', 500);
    }

    /**
     * Example of unauthorized response
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function unauthorized()
    {
        return $this->unauthorizedResponse('You are not authorized to access this resource');
    }
}
