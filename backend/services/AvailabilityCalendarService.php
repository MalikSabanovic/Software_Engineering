<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/AvailabilityCalendarDao.php';

class AvailabilityCalendarService extends BaseService {

    public function __construct() {
        $this->dao = new AvailabilityCalendarDao();
        parent::__construct($this->dao);
    }





    public function getAvailabilityByInstructor($instructorId) {
        if (!is_numeric($instructorId)) throw new Exception("Instructor ID must be numeric.");
        return $this->dao->getAvailabilityByInstructor($instructorId);
    }

    public function getAvailableInstructorsByDate($date) {
    if (empty($date)) throw new Exception("Date parameter is required.");
    return $this->dao->getAvailableInstructorsByDate($date);
    }

}
