<?php
require_once __DIR__ . '/auth.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function respond(int $status, array $data): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_SLASHES);
    exit;
}
function find_user_index(array $users, string $username): int {
    foreach ($users as $i => $user) {
        if (isset($user['username']) && hash_equals((string)$user['username'], $username)) return $i;
    }
    return -1;
}
function valid_reservation(array $r): bool {
    $sites = [
        'woodland-campsite' => true, 'riverside-tent-site' => true,
        'mountain-cabin' => true, 'forest-glamping-tent' => true,
        'meadow-rv-site' => true, 'lakeview-rv-site' => true
    ];
    $start = $r['checkIn'] ?? '';
    $end = $r['checkOut'] ?? '';
    $guests = filter_var($r['guests'] ?? null, FILTER_VALIDATE_INT);
    $today = date('Y-m-d');
    return isset($sites[$r['siteId'] ?? '']) &&
        is_string($start) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $start) &&
        is_string($end) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $end) &&
        $start >= $today && $end > $start &&
        $guests !== false && $guests >= 1 && $guests <= 20;
}
$user = current_user();
$csrf = $_SESSION['booking_csrf'] ?? '';
if (!is_string($csrf) || $csrf === '') {
    $csrf = bin2hex(random_bytes(32));
    $_SESSION['booking_csrf'] = $csrf;
}
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($user === null) respond(200, ['user' => null, 'reservations' => [], 'csrfToken' => $csrf]);
    $users = load_users();
    $index = find_user_index($users, $user);
    if ($index < 0) respond(401, ['error' => 'Account not found. Please sign in again.']);
    $saved = $users[$index]['reservations'] ?? [];
    if (!is_array($saved)) $saved = [];
    respond(200, ['user' => $user, 'reservations' => array_values($saved), 'csrfToken' => $csrf]);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(405, ['error' => 'Method not allowed.']);
$providedCsrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!is_string($providedCsrf) || $csrf === '' || !hash_equals($csrf, $providedCsrf)) respond(403, ['error' => 'Security token expired. Refresh the page and try again.']);
if ($user === null) respond(401, ['error' => 'Sign in to save reservations to your account.']);
$payload = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($payload)) respond(400, ['error' => 'Invalid request data.']);
$users = load_users();
$index = find_user_index($users, $user);
if ($index < 0) respond(401, ['error' => 'Account not found. Please sign in again.']);
$reservations = $users[$index]['reservations'] ?? [];
if (!is_array($reservations)) $reservations = [];
$action = $payload['action'] ?? '';
if ($action === 'create' || $action === 'update') {
    $reservation = $payload['reservation'] ?? null;
    if (!is_array($reservation) || !valid_reservation($reservation)) respond(422, ['error' => 'Choose a valid site, check-in and check-out date, and guest count.']);
    if ($action === 'create') {
        $reservation['id'] = bin2hex(random_bytes(16));
        $reservations[] = $reservation;
    } else {
        $id = $payload['id'] ?? '';
        $found = false;
        foreach ($reservations as $i => $saved) {
            if (isset($saved['id']) && is_string($id) && hash_equals((string)$saved['id'], $id)) {
                $reservation['id'] = $id;
                $reservations[$i] = $reservation;
                $found = true;
                break;
            }
        }
        if (!$found) respond(404, ['error' => 'Reservation not found on this account.']);
    }
} elseif ($action === 'delete') {
    $id = $payload['id'] ?? '';
    $before = count($reservations);
    $reservations = array_values(array_filter($reservations, function ($r) use ($id) {
        return !isset($r['id']) || !is_string($id) || !hash_equals((string)$r['id'], $id);
    }));
    if (count($reservations) === $before) respond(404, ['error' => 'Reservation not found on this account.']);
} else {
    respond(400, ['error' => 'Unknown reservation action.']);
}
$users[$index]['reservations'] = array_values($reservations);
if (!save_users($users)) respond(500, ['error' => 'Could not save your account reservation. Check that users.json is writable.']);
respond(200, ['user' => $user, 'reservations' => array_values($reservations), 'csrfToken' => $csrf]);
?>