<?php
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../data/roles.php';

/**
 * @OA\Get(
 *     path="/availability/instructor/{id}",
 *     tags={"Availability"},
 *     summary="Get availability for a specific instructor",
 *     security={{"ApiKey": {}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Instructor ID",
 *         @OA\Schema(type="integer", example=4)
 *     ),
 *     @OA\Response(response=200, description="List of available days for the instructor")
 * )
 */
Flight::route('GET /availability/instructor/@id', function($id) {
    Flight::json(Flight::availabilityService()->getAvailabilityByInstructor($id));
});





/**
 * @OA\Get(
 *     path="/availability/active",
 *     tags={"Availability"},
 *     summary="Get all instructors available on a specific date",
 *     security={{"ApiKey": {}}}, 
 *     @OA\Parameter(
 *         name="date",
 *         in="query",
 *         required=true,
 *         description="Date to check availability (format YYYY-MM-DD)",
 *         @OA\Schema(type="string", format="date", example="2025-05-28")
 *     ),
 *     @OA\Response(response=200, description="List of available instructors")
 * )
 */
Flight::route('GET /availability/active', function () {
    Flight::auth_middleware()->authorizeRoles([Roles::USER]);

    $date = Flight::request()->query['date'];
    if (!$date) {
        Flight::halt(400, "Missing required 'date' parameter.");
    }

    try {
        $instructors = Flight::availabilityService()->getAvailableInstructorsByDate($date);
        Flight::json($instructors);
    } catch (Exception $e) {
        Flight::halt(500, $e->getMessage());
    }
});
