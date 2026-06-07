<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/TestCase.php';

class TestableReviewService extends ReviewService
{
    public function __construct($reviewDao, $bookingDao)
    {
        setObjectProperty($this, BaseService::class, 'dao', $reviewDao);
        setObjectProperty($this, ReviewService::class, 'bookingDao', $bookingDao);
    }
}

class FakeReviewDao
{
    public array $inserted = [];

    public function insert($data)
    {
        $this->inserted = $data;
        return 555;
    }
}

class FakeBookingHistoryDao
{
    private bool $userHasBooking;

    public function __construct(bool $userHasBooking)
    {
        $this->userHasBooking = $userHasBooking;
    }

    public function userHasBooking($userId)
    {
        return $this->userHasBooking;
    }
}

class ReviewServiceTest extends TestCase
{
    public function testAddReviewRejectsGradeOutsideAllowedRange(): void
    {
        $service = new TestableReviewService(new FakeReviewDao(), new FakeBookingHistoryDao(true));

        $this->expectException(function () use ($service) {
            $service->addReview([
                'user_id' => 1,
                'grade' => 6,
                'note' => 'Too high'
            ]);
        }, 'between 1 and 5');
    }

    public function testAddReviewRejectsUserWithoutBooking(): void
    {
        $service = new TestableReviewService(new FakeReviewDao(), new FakeBookingHistoryDao(false));

        $this->expectException(function () use ($service) {
            $service->addReview([
                'user_id' => 1,
                'grade' => 5,
                'note' => 'Great lesson'
            ]);
        }, 'must have at least one booking');
    }

    public function testAddReviewSucceedsForUserWithBooking(): void
    {
        $reviewDao = new FakeReviewDao();
        $service = new TestableReviewService($reviewDao, new FakeBookingHistoryDao(true));

        $newId = $service->addReview([
            'user_id' => 1,
            'grade' => 5,
            'note' => 'Great lesson'
        ]);

        $this->assertSame(555, $newId);
        $this->assertSame(1, $reviewDao->inserted['user_id']);
        $this->assertSame(5, $reviewDao->inserted['grade']);
    }
}
