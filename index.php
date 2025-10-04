<?php
require('vendor/autoload.php');

use App\ReservationService;
use App\Room;
use App\User;


$user1 = new User(1, "John Doe");
$user2 = new User(2, "Jane Smith");

$room1 = new Room(1, 50, "Salle A");
$room2 = new Room(2, 30, "Salle B");

$service = new ReservationService();

echo "=== TEST 1 ===\n";
echo "<br />";
$service->reserver($user1, $room1, new DateTime('2025-10-15 10:00'), new DateTime('2026-10-15 12:00'));

echo "\n=== TEST 2 ===\n";
echo "<br />";
$service->reserver($user2, $room1, new DateTime('2025-10-10 11:00'), new DateTime('2026-10-15 13:00'));

echo "\n=== TEST 3 ===\n";
echo "<br />";
$service->reserver($user2, $room2, new DateTime('2025-10-15 11:00'), new DateTime('2026-10-15 13:00'));

$service->listerReservations();