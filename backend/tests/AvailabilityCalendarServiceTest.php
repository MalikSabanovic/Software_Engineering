<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/TestCase.php';

class TestableAvailabilityCalendarService extends AvailabilityCalendarService
{
    public function __construct($dao)
    {
        setObjectProperty($this, BaseService::class, 'dao', $dao);
    }
}

class FakeAvailabilityDao
{
    public bool $existsResult = false;
    public bool $hasConflictResult = false;
    public array $inserted = [];

    public function exists($instructorId, $date, $status)
    {
        return $this->existsResult;
    }

    public function hasConflict($instructorId, $date)
    {
        return $this->hasConflictResult;
    }

    public function insert($data)
    {
        $this->inserted = $data;
        return 99;
    }
}

class AvailabilityCalendarServiceTest extends TestCase
{
    public function testAddAvailabilityRejectsPastDate(): void
    {
        $dao = new FakeAvailabilityDao();
        $service = new TestableAvailabilityCalendarService($dao);

        $pastDate = date('Y-m-d', strtotime('-1 day'));

        $this->expectException(function () use ($service, $pastDate) {
            $service->addAvailability(5, $pastDate, 'active');
        }, 'past dates');
    }

    public function testAddAvailabilityCreatesRecordForFutureDate(): void
    {
        $dao = new FakeAvailabilityDao();
        $service = new TestableAvailabilityCalendarService($dao);

        $futureDate = date('Y-m-d', strtotime('+3 days'));
        $newId = $service->addAvailability(5, $futureDate, 'active');

        $this->assertSame(99, $newId);
        $this->assertSame(5, $dao->inserted['instructor_id']);
        $this->assertSame($futureDate, $dao->inserted['date']);
        $this->assertSame('active', $dao->inserted['status']);
    }
}
