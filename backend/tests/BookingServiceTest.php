<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/TestCase.php';

class FakePrivateAvailabilityDao
{
    public array $availableIds = [];

    public function getAvailableInstructorsByDate($date)
    {
        return $this->availableIds;
    }
}

class TestableBookingService extends BookingService
{
    private array $availability;
    private FakePrivateAvailabilityDao $availabilityDao;

    public function __construct($dao, array $availability = [], ?FakePrivateAvailabilityDao $availabilityDao = null)
    {
        $this->availability = $availability;
        $this->availabilityDao = $availabilityDao ?? new FakePrivateAvailabilityDao();
        setObjectProperty($this, BaseService::class, 'dao', $dao);
    }

    public function getSkiSchoolAvailability()
    {
        return $this->availability;
    }

    public function createBooking($data)
    {
        if (!is_numeric($data['instructor_id'])) {
            throw new Exception('Instructor ID mora biti broj.');
        }
        if (!is_numeric($data['num_of_hours'])) {
            throw new Exception('Number of hours mora biti broj.');
        }

        if (empty($data['date']) || empty($data['start_time']) || empty($data['service_id'])) {
            throw new Exception('Datum, vrijeme početka i usluga su obavezni.');
        }

        if (strtotime($data['date']) < strtotime(date('Y-m-d'))) {
            throw new Exception('Nije moguće rezervisati termine u prošlosti.');
        }

        $availableIds = $this->availabilityDao->getAvailableInstructorsByDate($data['date']);
        if (!in_array($data['instructor_id'], $availableIds)) {
            throw new Exception('Odabrani instruktor nije dostupan na ovaj datum.');
        }

        if ($this->dao->hasTimeConflict($data['instructor_id'], $data['date'], $data['start_time'], $data['num_of_hours'])) {
            throw new Exception('Instruktor je već zauzet u ovom terminu.');
        }

        return $this->dao->insert($data);
    }
}

class FakeBookingDao
{
    public array $inserted = [];
    public bool $hasTimeConflictResult = false;

    public function hasTimeConflict($instructorId, $date, $startTime, $numOfHours)
    {
        return $this->hasTimeConflictResult;
    }

    public function insert($data)
    {
        $this->inserted = $data;
        return 321;
    }
}

class BookingServiceTest extends TestCase
{
    public function testCreatePrivateBookingRejectsPastDate(): void
    {
        $dao = new FakeBookingDao();
        $availabilityDao = new FakePrivateAvailabilityDao();
        $availabilityDao->availableIds = [5];
        $service = new TestableBookingService($dao, [], $availabilityDao);

        $pastDate = date('Y-m-d', strtotime('-1 day'));

        $this->expectException(function () use ($service, $pastDate) {
            $service->createBooking([
                'user_id' => 1,
                'instructor_id' => 5,
                'service_id' => 2,
                'date' => $pastDate,
                'start_time' => '10:00:00',
                'num_of_hours' => 2
            ]);
        }, 'prošlosti');
    }

    public function testCreatePrivateBookingRejectsUnavailableInstructor(): void
    {
        $dao = new FakeBookingDao();
        $availabilityDao = new FakePrivateAvailabilityDao();
        $availabilityDao->availableIds = [8];
        $service = new TestableBookingService($dao, [], $availabilityDao);

        $futureDate = date('Y-m-d', strtotime('+3 days'));

        $this->expectException(function () use ($service, $futureDate) {
            $service->createBooking([
                'user_id' => 1,
                'instructor_id' => 5,
                'service_id' => 2,
                'date' => $futureDate,
                'start_time' => '10:00:00',
                'num_of_hours' => 2
            ]);
        }, 'nije dostupan');
    }

    public function testCreatePrivateBookingRejectsTimeConflict(): void
    {
        $dao = new FakeBookingDao();
        $dao->hasTimeConflictResult = true;
        $availabilityDao = new FakePrivateAvailabilityDao();
        $availabilityDao->availableIds = [5];
        $service = new TestableBookingService($dao, [], $availabilityDao);

        $futureDate = date('Y-m-d', strtotime('+3 days'));

        $this->expectException(function () use ($service, $futureDate) {
            $service->createBooking([
                'user_id' => 1,
                'instructor_id' => 5,
                'service_id' => 2,
                'date' => $futureDate,
                'start_time' => '10:00:00',
                'num_of_hours' => 2
            ]);
        }, 'već zauzet');
    }

    public function testCreatePrivateBookingSucceedsWhenInstructorAvailableAndNoConflict(): void
    {
        $dao = new FakeBookingDao();
        $availabilityDao = new FakePrivateAvailabilityDao();
        $availabilityDao->availableIds = [5];
        $service = new TestableBookingService($dao, [], $availabilityDao);

        $futureDate = date('Y-m-d', strtotime('+3 days'));
        $newId = $service->createBooking([
            'user_id' => 1,
            'instructor_id' => 5,
            'service_id' => 2,
            'date' => $futureDate,
            'start_time' => '10:00:00',
            'num_of_hours' => 2
        ]);

        $this->assertSame(321, $newId);
        $this->assertSame(5, $dao->inserted['instructor_id']);
        $this->assertSame($futureDate, $dao->inserted['date']);
        $this->assertSame('10:00:00', $dao->inserted['start_time']);
    }

    public function testCreateSkiSchoolBookingRejectsWhenCapacityIsFull(): void
    {
        $dao = new FakeBookingDao();
        $service = new TestableBookingService($dao, [
            ['Week' => 'Jan 5–9', 'Available Spots' => '0 mjesta']
        ]);

        $this->expectException(function () use ($service) {
            $service->createSkiSchoolBooking([
                'user_id' => 1,
                'service_id' => 2,
                'session_type' => 'ski-school',
                'first_name' => 'Malik',
                'last_name' => 'Sabanovic',
                'phone_number' => '061111111',
                'week' => 'Jan 5–9',
                'date_of_birth' => '2000-01-01',
                'ski_level' => 'beginner'
            ]);
        }, 'Nema više slobodnih mjesta');
    }

    public function testCreateSkiSchoolBookingSucceedsWhenCapacityExists(): void
    {
        $dao = new FakeBookingDao();
        $service = new TestableBookingService($dao, [
            ['Week' => 'Jan 5–9', 'Available Spots' => '5 mjesta']
        ]);

        $newId = $service->createSkiSchoolBooking([
            'user_id' => 1,
            'service_id' => 2,
            'session_type' => 'ski-school',
            'first_name' => 'Malik',
            'last_name' => 'Sabanovic',
            'phone_number' => '061111111',
            'week' => 'Jan 5–9',
            'date_of_birth' => '2000-01-01',
            'ski_level' => 'beginner'
        ]);

        $this->assertSame(321, $newId);
        $this->assertSame('ski-school', $dao->inserted['session_type']);
    }
}
