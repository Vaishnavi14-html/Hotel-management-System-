<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/config/database.php';

if (empty($_SESSION['booking_csrf'])) {
    $_SESSION['booking_csrf'] = bin2hex(random_bytes(32));
}

$roomTypes = [
    'Single Room' => 2500.00,
    'Deluxe Room' => 3500.00,
    'Junior Suite' => 4500.00,
    'Family Suite' => 5500.00,
];

$errors = [];
$successReference = null;
$values = [
    'guest_name' => '',
    'phone' => '',
    'guests' => '1',
    'room_type' => 'Deluxe Room',
    'check_in' => '',
    'check_out' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $_) {
        $values[$key] = trim((string) ($_POST[$key] ?? ''));
    }

    $token = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals($_SESSION['booking_csrf'], $token)) {
        $errors[] = 'Your session token is invalid. Refresh the page and try again.';
    }

    if ($values['guest_name'] === '' || mb_strlen($values['guest_name']) > 100) {
        $errors[] = 'Enter a name of up to 100 characters.';
    }

    if (!preg_match('/^[0-9+() -]{7,20}$/', $values['phone'])) {
        $errors[] = 'Enter a valid phone number (7–20 characters).';
    }

    $guestCount = filter_var($values['guests'], FILTER_VALIDATE_INT);
    if ($guestCount === false || $guestCount < 1 || $guestCount > 8) {
        $errors[] = 'Guest count must be between 1 and 8.';
    }

    if (!array_key_exists($values['room_type'], $roomTypes)) {
        $errors[] = 'Select a valid room type.';
    }

    $checkIn = DateTimeImmutable::createFromFormat('!Y-m-d', $values['check_in']);
    $checkOut = DateTimeImmutable::createFromFormat('!Y-m-d', $values['check_out']);
    $today = new DateTimeImmutable('today');

    if (!$checkIn || $checkIn->format('Y-m-d') !== $values['check_in'] || $checkIn < $today) {
        $errors[] = 'Check-in must be today or a future date.';
    }
    if (!$checkOut || $checkOut->format('Y-m-d') !== $values['check_out'] ||
        ($checkIn && $checkOut <= $checkIn)) {
        $errors[] = 'Check-out must be after check-in.';
    }

    if (!$errors) {
        try {
            $db = database_connection();
            $db->begin_transaction();

            // Lock the selected inventory row so simultaneous requests cannot
            // both reserve the same demo room for overlapping dates.
            $roomQuery = $db->prepare(
                'SELECT id FROM rooms WHERE room_type = ? AND is_active = 1 LIMIT 1 FOR UPDATE'
            );
            $roomQuery->bind_param('s', $values['room_type']);
            $roomQuery->execute();
            $room = $roomQuery->get_result()->fetch_assoc();

            if (!$room) {
                throw new RuntimeException('The selected room is not currently available.');
            }

            $roomId = (int) $room['id'];
            $availability = $db->prepare(
                "SELECT id FROM bookings
                 WHERE room_id = ?
                   AND status IN ('pending', 'confirmed')
                   AND check_in < ?
                   AND check_out > ?
                 LIMIT 1"
            );
            $checkInValue = $values['check_in'];
            $checkOutValue = $values['check_out'];
            $availability->bind_param('iss', $roomId, $checkOutValue, $checkInValue);
            $availability->execute();

            if ($availability->get_result()->fetch_assoc()) {
                throw new RuntimeException('This room is already booked for the selected dates.');
            }

            $guestName = $values['guest_name'];
            $phone = $values['phone'];
            $roomType = $values['room_type'];
            $price = $roomTypes[$roomType];
            $insert = $db->prepare(
                'INSERT INTO bookings (room_id, guest_name, phone, guest_count, check_in, check_out, nightly_rate, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $status = 'pending';
            $insert->bind_param(
                'ississds',
                $roomId,
                $guestName,
                $phone,
                $guestCount,
                $checkInValue,
                $checkOutValue,
                $price,
                $status
            );
            $insert->execute();
            $bookingId = (int) $db->insert_id;
            $db->commit();

            $successReference = 'HL-' . str_pad((string) $bookingId, 6, '0', STR_PAD_LEFT);
            $_SESSION['booking_csrf'] = bin2hex(random_bytes(32));
            foreach ($values as $key => $_) {
                $values[$key] = '';
            }
            $values['guests'] = '1';
            $values['room_type'] = 'Deluxe Room';
        } catch (Throwable $exception) {
            if (isset($db) && $db instanceof mysqli) {
                try { $db->rollback(); } catch (Throwable $ignored) {}
            }
            $errors[] = $exception instanceof RuntimeException
                ? $exception->getMessage()
                : 'Booking could not be saved. Check the database setup and try again.';
        }
    }
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Book a Room | Hotel Landmark</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">
<main class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="card shadow">
        <div class="card-body p-4 p-md-5">
          <h1 class="h2 mb-2">Booking Details</h1>
          <p class="text-secondary">Submit a booking request for Hotel Landmark.</p>

          <?php if ($successReference): ?>
            <div class="alert alert-success" role="status">
              Booking request received. Your reference is
              <strong><?= escape($successReference) ?></strong>.
              Status: pending confirmation. This demo does not process payments.
            </div>
          <?php endif; ?>

          <?php if ($errors): ?>
            <div class="alert alert-danger" role="alert">
              <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                  <li><?= escape($error) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form method="post" action="booking.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= escape($_SESSION['booking_csrf']) ?>">
            <div class="mb-3">
              <label class="form-label" for="guest_name">Full name</label>
              <input class="form-control" id="guest_name" name="guest_name" maxlength="100" required value="<?= escape($values['guest_name']) ?>">
            </div>
            <div class="mb-3">
              <label class="form-label" for="phone">Phone number</label>
              <input class="form-control" id="phone" name="phone" maxlength="20" required value="<?= escape($values['phone']) ?>">
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label" for="guests">Guests</label>
                <input class="form-control" type="number" id="guests" name="guests" min="1" max="8" required value="<?= escape($values['guests']) ?>">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label" for="room_type">Room type</label>
                <select class="form-select" id="room_type" name="room_type" required>
                  <?php foreach ($roomTypes as $type => $rate): ?>
                    <option value="<?= escape($type) ?>" <?= $values['room_type'] === $type ? 'selected' : '' ?>>
                      <?= escape($type) ?> — ₹<?= number_format($rate, 2) ?>/night
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label" for="check_in">Check-in</label>
                <input class="form-control" type="date" id="check_in" name="check_in" required value="<?= escape($values['check_in']) ?>">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label" for="check_out">Check-out</label>
                <input class="form-control" type="date" id="check_out" name="check_out" required value="<?= escape($values['check_out']) ?>">
              </div>
            </div>
            <button class="btn btn-primary w-100" type="submit">Submit Booking Request</button>
            <a class="btn btn-link w-100 mt-2" href="index.html">Back to hotel website</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
<script>
  const checkIn = document.querySelector("#check_in");
  const checkOut = document.querySelector("#check_out");
  checkIn.addEventListener("change", () => {
    checkOut.min = checkIn.value;
    if (checkOut.value && checkOut.value <= checkIn.value) checkOut.value = "";
  });
</script>
</body>
</html>
