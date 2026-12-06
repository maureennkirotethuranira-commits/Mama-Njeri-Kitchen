<?php
// Receives and stores a restaurant table reservation.
$host = 'localhost';
$db   = 'mama_njeri_kitchen';
$user = 'root';
$pass = ''; // Default XAMPP MySQL password is usually blank.
$charset = 'utf8mb4';

function showMessage(string $title, string $message): void {
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</title>';
    echo '<style>body{font-family:Arial,sans-serif;background:#fff8ea;color:#302b25;display:grid;place-items:center;min-height:100vh;margin:0}.box{background:white;padding:32px;border-radius:8px;max-width:520px;text-align:center;box-shadow:0 8px 24px #263d2c20}h1{color:#263d2c}a{display:inline-block;margin-top:16px;padding:11px 18px;background:#263d2c;color:white;text-decoration:none;border-radius:4px}</style></head><body><main class="box"><h1>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h1><p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p><a href="../html/index.html#reservation">Back to website</a></main></body></html>';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); showMessage('Invalid request', 'Please submit the reservation form on the website.'); exit;
}
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$date = trim($_POST['date'] ?? '');
$guests = filter_var($_POST['guests'] ?? null, FILTER_VALIDATE_INT);
$meal = trim($_POST['meal'] ?? '');
$requests = trim($_POST['requests'] ?? '');

if (mb_strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^[+0-9()\s-]{7,20}$/', $phone) || !$guests || $guests < 1 || $guests > 30) {
    http_response_code(400); showMessage('Check your details', 'Some information is missing or invalid. Please go back and correct the form.'); exit;
}
$dateObject = DateTime::createFromFormat('Y-m-d', $date);
if (!$dateObject || $dateObject->format('Y-m-d') !== $date || $date < date('Y-m-d')) {
    http_response_code(400); showMessage('Invalid date', 'Please choose today or a future reservation date.'); exit;
}
try {
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $sql = 'INSERT INTO reservations (full_name, email, telephone, reservation_date, guests, preferred_meal, special_requests) VALUES (:name, :email, :phone, :date, :guests, :meal, :requests)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':name'=>$name, ':email'=>$email, ':phone'=>$phone, ':date'=>$date, ':guests'=>$guests, ':meal'=>$meal ?: null, ':requests'=>$requests ?: null]);
    showMessage('Reservation request received', 'Thank you, ' . $name . '. Your request has been saved. The restaurant will contact you to confirm availability.');
} catch (PDOException $e) {
    error_log('Mama Njeri reservation error: ' . $e->getMessage());
    http_response_code(500); showMessage('Unable to save reservation', 'The reservation could not be saved. Please check that MySQL is running and the database has been imported, then try again.');
}
?>
