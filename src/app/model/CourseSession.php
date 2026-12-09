<?php
namespace src\app\model;

use DateTime;

class CourseSession {
    private ?int $id;
    private bool $state;
    private DateTime $start_time;
    private DateTime $end_time;
    private User $trainer;
    private Location $location;
    private Course $course;

    function __construct(bool $state, DateTime $start_time, DateTime $end_time, User $trainer, Location $location, Course $course, ?int $id = null) {
        $this->id = $id;
        $this->state = $state;
        $this->start_time = $start_time;
        $this->end_time = $end_time;
        $this->trainer = $trainer;
        $this->location = $location;
        $this->course = $course;
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'state' => $this->state,
            'start_time' => $this->start_time->format('Y-m-d H:i:s'),
            'end_time' => $this->end_time->format('Y-m-d H:i:s'),
            'trainer' => $this->trainer->toArray(),
            'location' => $this->location->toArray(),
            'course' => $this->course->toArray()
        ];
    }

    public function getId(): ?int {
        return $this->id;
    }
    public function getState(): bool {
        return $this->state;
    }
    public function getStartTime(): DateTime {
        return $this->start_time;
    }
    public function getEndTime(): DateTime {
        return $this->end_time;
    }
    public function getTrainer(): User {
        return $this->trainer;
    }
    public function getLocation(): Location {
        return $this->location;
    }
    public function getCourse(): Course {
        return $this->course;
    }

    public function setState(bool $state): void {
        $this->state = $state;
    }
    public function setStartTime(DateTime $start_time): void {
        $this->start_time = $start_time;
    }
    public function setEndTime(DateTime $end_time): void {
        $this->end_time = $end_time;
    }
    public function setTrainer(User $trainer): void {
        $this->trainer = $trainer;
    }
    public function setLocation(Location $location): void {
        $this->location = $location;
    }
    public function setCourse(Course $course): void {
        $this->course = $course;
    }



}


?>