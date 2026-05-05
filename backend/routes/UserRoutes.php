<?php
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../data/roles.php';


/**
 * @OA\Post(
 *     path="/users",
 *     tags={"Users"},
 *     summary="Register a new user",
 *     security={{"ApiKey": {}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name", "surname", "username", "password", "role"},
 *             @OA\Property(property="name", type="string", example="Ana"),
 *             @OA\Property(property="surname", type="string", example="Petrovic"),
 *             @OA\Property(property="username", type="string", example="ana123"),
 *             @OA\Property(property="password", type="string", example="pass123"),
 *             @OA\Property(property="role", type="string", example="user")
 *         )
 *     ),
 *     @OA\Response(response=200, description="User registered")
 * )
 */
Flight::route('POST /users', function () {
    try {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::userService()->registerUser($data));
    } catch (Exception $e) {
        Flight::halt(400, $e->getMessage());
    }
});

/**
 * @OA\Get(
 *     path="/users/{role}",
 *     tags={"Users"},
 *     summary="Get users by role",
 *     @OA\Parameter(
 *         name="role",
 *         in="path",
 *         required=true,
 *         description="User role: user, instructor, or admin",
 *         @OA\Schema(type="string", example="instructor")
 *     ),
 *     @OA\Response(response=200, description="Users filtered by role")
 * )
 */
Flight::route('GET /users/@role', function($role) {
    try {
        Flight::json(Flight::userService()->getUsersByRole($role));
    } catch (Exception $e) {
        Flight::halt(400, $e->getMessage());
    }
});


/**
 * @OA\Get(
 *     path="/users/{id}/has-bookings",
 *     tags={"Users"},
 *     summary="Check if a user has made any bookings",
 *     security={{"ApiKey": {}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="User ID",
 *         @OA\Schema(type="integer", example=5)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Returns true or false",
 *         @OA\JsonContent(
 *             @OA\Property(property="has_booking", type="boolean", example=true)
 *         )
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Unauthorized access"
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Invalid request"
 *     )
 * )
 */
Flight::route('GET /users/@id/has-bookings', function($id) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);

    try {
        $hasBooking = Flight::bookingService()->userHasBooking($id);
        Flight::json(['has_booking' => $hasBooking]);
    } catch (Exception $e) {
        Flight::halt(400, $e->getMessage());
    }
});