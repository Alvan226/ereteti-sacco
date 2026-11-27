<?php
// CREATE: Record a new milk delivery.
require_once 'includes/db.php';

// Only allow POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: deliveries.php');
    exit;
}

// Read and clean submitted values.
$member = strtoupper(trim($_POST['member_no'] ?? ''));
$date = $_POST['delivery_date'] ?? '';
$session = $_POST['session'] ?? '';
$litres = $_POST['litres'] ?? '';

// Validate submitted values on the server.
$errors = [];

if (!preg_match('/^ER-[0-9]{4}$/', $member)) {
    $errors[] = 'The member number must be ER- and four digits, such as ER-0001.';
}

if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $date)) {
    $errors[] = 'Choose the date of the delivery.';
} elseif (!checkdate(
    (int) substr($date, 5, 2),
    (int) substr($date, 8, 2),
    (int) substr($date, 0, 4)
)) {
    $errors[] = 'Enter a valid delivery date.';
}

if ($session !== 'MORNING' && $session !== 'EVENING') {
    $errors[] = 'Choose the morning or the evening session.';
}

if (!is_numeric($litres) || $litres <= 0 || $litres > 60) {
    $errors[] = 'Litres must be more than 0 and at most 60.';
}

// Find the farmer using a prepared SELECT.
if (count($errors) === 0) {

    $stmt = mysqli_prepare(
        $conn,
        'SELECT farmer_id FROM farmer WHERE member_no = ?'
    );

    mysqli_stmt_bind_param($stmt, 's', $member);
    mysqli_stmt_execute($stmt);

    $farmer = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($farmer === null) {
        $errors[] = 'No farmer has the member number ' . $member . '.';
    }
}

// Insert the delivery using a prepared INSERT.
if (count($errors) === 0) {

    $farmerId = (int) $farmer['farmer_id'];
    $litres = (float) $litres;

    $stmt = mysqli_prepare(
        $conn,
        'INSERT INTO milk_delivery
        (farmer_id, delivery_date, session, litres)
        VALUES (?, ?, ?, ?)'
    );

    mysqli_stmt_bind_param(
        $stmt,
        'issd',
        $farmerId,
        $date,
        $session,
        $litres
    );

    try {
        mysqli_stmt_execute($stmt);

        header('Location: deliveries.php?date=' . $date . '&saved=1');
        exit;

    } catch (mysqli_sql_exception $e) {

        if ($e->getCode() === 1062) {
            $errors[] = $member . ' has already delivered in the '
                . strtolower($session) . ' session on ' . $date . '.';
        } else {
            throw $e;
        }
    }
}

// Display validation or database errors.
$page_title = 'Delivery not recorded';
include 'includes/header.php';
?>

<main>

    <h2>The delivery was not recorded</h2>

    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul>

    <p>
        <a href="deliveries.php">Back to the deliveries</a>
    </p>

</main>

<?php include 'includes/footer.php'; ?>