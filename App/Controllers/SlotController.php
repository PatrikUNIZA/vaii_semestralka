<?php

namespace App\Controllers;

use App\Models\Course;
use App\Models\Slot;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class SlotController extends BaseController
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

    public function add(Request $request): Response
    {
        $courses = Course::getAll();
        return $this->html(['slot' => new Slot(), 'courses' => $courses], 'form');
    }

    public function edit(Request $request): Response
    {
        $slot = Slot::getOne($request->value('id'));
        if ($slot == null) {
            throw new HttpException(404);
        }

        $courses = Course::getAll();
        return $this->html(['slot' => $slot, 'courses' => $courses], 'form');
    }

    public function save(Request $request): Response
    {
        $id = $request->value('id');

        if ($id) {
            $slot = Slot::getOne($id);
            if ($slot == null) {
                throw new HttpException(404);
            }
        } else {
            $slot = new Slot();
        }

        $slot->setCourseId((int)$request->value('courseId'));
        $slot->setDay((int)$request->value('day'));
        $slot->setStartTime($request->value('startTime'));
        $slot->setEndTime($request->value('endTime'));
        $slot->setRoom($request->value('room'));
        $slot->setType((int)$request->value('type'));
        $slot->save();

        return $this->redirect($this->url('slot.index'));
    }

    public function delete(Request $request): Response
    {
        $slot = Slot::getOne($request->value('id'));
        if ($slot == null) {
            throw new HttpException(404);
        }

        $slot->delete();
        return $this->redirect($this->url('slot.index'));
    }
}
