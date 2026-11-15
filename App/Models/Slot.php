<?php

namespace App\Models;

use Framework\Core\Model;

class Slot extends Model
{
    public const DAYS = ['Pondelok', 'Utorok', 'Streda', 'Štvrtok', 'Piatok'];
    public const TYPES = ['Prednáška', 'Cvičenie', 'Laboratórium'];

    protected ?int $id = null;
    protected ?int $courseId = null;
    protected ?int $day = null;
    protected ?string $startTime = null;
    protected ?string $endTime = null;
    protected ?string $room = null;
    protected ?int $type = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCourseId(): ?int
    {
        return $this->courseId;
    }

    public function setCourseId(int $courseId): void
    {
        $this->courseId = $courseId;
    }

    public function getCourse(): ?Course
    {
        return $this->getOneRelated(Course::class);
    }

    public function getDay(): ?int
    {
        return $this->day;
    }

    public function getDayName(): string
    {
        return self::DAYS[$this->day];
    }

    public function setDay(int $day): void
    {
        $this->day = $day;
    }

    public function getStartTime(): ?string
    {
        return $this->startTime;
    }

    public function setStartTime(string $startTime): void
    {
        $this->startTime = $startTime;
    }

    public function getEndTime(): ?string
    {
        return $this->endTime;
    }

    public function setEndTime(string $endTime): void
    {
        $this->endTime = $endTime;
    }

    public function getRoom(): ?string
    {
        return $this->room;
    }

    public function setRoom(string $room): void
    {
        $this->room = $room;
    }

    public function getType(): ?int
    {
        return $this->type;
    }

    public function getTypeName(): string
    {
        return self::TYPES[$this->type];
    }

    public function setType(int $type): void
    {
        $this->type = $type;
    }
}
