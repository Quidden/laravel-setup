<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\ExternalTaskService;
class ExternalApiController extends Controller
{
    public function index(ExternalTaskService $service): JsonResponse
    {
        $data = $service->getExternalTasks();
        return response()->json(
            $data['data'],
            $data['status']
        );
    }

    public function senddata( Request $request, ExternalTaskService $service): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'completed' => ['required', 'boolean'],
            'userId' => ['required', 'integer', 'min:1'],
        ]);
        $result = $service->sendTaskData($data);

        return response()->json(
            $result['data'],
            $result['status']
        );
    }

    public function show(ExternalTaskService $service, int $id): JsonResponse
    {
        $data = $service->getExternalTaskById($id);
        return response()->json(
            $data['data'],
            $data['status']
        );
    }
}
