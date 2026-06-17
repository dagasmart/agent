<?php

namespace DagaSmart\Agent\Http\Controllers;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\JsonResponse;

class AgentController extends AdminController
{
    public function index(): JsonResponse|JsonResource
    {
        $page = $this->basePage()->body('Agent Extension.');

        return $this->response()->success($page);
    }
}
