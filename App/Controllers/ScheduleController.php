<?php

namespace App\Controllers;

use App\Models\Slot;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class ScheduleController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    public function index(Request $request): Response
    {
        $slots = Slot::getAll();
        return $this->html(['slots' => $slots]);
    }
}
