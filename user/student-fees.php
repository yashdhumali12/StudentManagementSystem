<?php
session_start();
include('includes/dbconnection.php'); // PDO connection
include('includes/phpqrcode/qrlib.php'); // Include QR code library

if (!isset($_SESSION['studentid'])) {
    header('Location: student-login.php');
    exit();
}

$studentId = $_SESSION['studentid'];

// ✅ Handle Pay Now
if (isset($_GET['pay']) && is_numeric($_GET['pay'])) {
    $feeId = $_GET['pay'];
    $stmt = $dbh->prepare("UPDATE student_fees SET payment_status='Paid', payment_date=NOW() WHERE student_id=:student_id AND fee_id=:fee_id");
    $stmt->bindParam(':student_id', $studentId);
    $stmt->bindParam(':fee_id', $feeId);
    $stmt->execute();
    header("Location: student-fees.php");
    exit();
}

// Get student's class_id
$stmt = $dbh->prepare("SELECT class_id FROM tblstudents WHERE id=:id");
$stmt->bindParam(':id', $studentId);
$stmt->execute();
$student = $stmt->fetch(PDO::FETCH_ASSOC);

$class_id = $student['class_id'] ?? 0;

// Ensure student_fees records exist for each fee
$feesCheck = $dbh->prepare("SELECT id FROM fees WHERE class_id=:class_id");
$feesCheck->bindParam(':class_id', $class_id);
$feesCheck->execute();
$allFees = $feesCheck->fetchAll(PDO::FETCH_ASSOC);

foreach ($allFees as $f) {
    $stmt = $dbh->prepare("INSERT IGNORE INTO student_fees (student_id, fee_id) VALUES (:student_id, :fee_id)");
    $stmt->bindParam(':student_id', $studentId);
    $stmt->bindParam(':fee_id', $f['id']);
    $stmt->execute();
}

// Get all fees assigned to this student
$stmt = $dbh->prepare("
    SELECT f.id AS fee_id, f.amount, f.due_date, f.description, sf.payment_status, sf.payment_date
    FROM fees f
    LEFT JOIN student_fees sf ON sf.fee_id = f.id AND sf.student_id = :student_id
    WHERE f.class_id = :class_id
");
$stmt->bindParam(':student_id', $studentId);
$stmt->bindParam(':class_id', $class_id);
$stmt->execute();
$fees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Fees</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { font-family: Arial; padding: 20px; background: #f4f4f4; }
h2 { color: #764ba2; }
table { width: 100%; border-collapse: collapse; background: #fff; }
th, td { padding: 12px; border: 1px solid #ccc; text-align: center; }
th { background: #764ba2; color: #fff; }
.paid { color: green; font-weight: bold; }
.pending { color: red; font-weight: bold; }
button.pay-btn { padding: 6px 12px; background: #667eea; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
button.pay-btn:hover { background: #764ba2; }
img.qr { width: 80px; height: 80px; }
</style>
</head>
<body>
<h2>My Fees</h2>
<table>
<tr>
    <th>Amount</th>
    <th>Due Date</th>
    <th>Description</th>
    <th>Status</th>
    <th>Payment Date</th>
    <th>QR Code</th>
    <th>Action</th>
</tr>
<?php foreach($fees as $fee): ?>
<tr>
    <td><?php echo $fee['amount']; ?></td>
    <td><?php echo $fee['due_date']; ?></td>
    <td><?php echo $fee['description']; ?></td>
    <td class="<?php echo strtolower($fee['payment_status'] ?? 'pending'); ?>">
        <?php echo $fee['payment_status'] ?? 'Pending'; ?>
    </td>
    <td><?php echo $fee['payment_date'] ?? '-'; ?></td>
    <td>
        <?php if(($fee['payment_status'] ?? 'Pending') === 'Pending'): 
            $qrFile = 'qr_codes/fee_'.$fee['fee_id'].'_'.$studentId.'.png';
            if (!file_exists($qrFile)) {
                // Generate QR code
                QRcode::png("http://localhost/SMSPROJECT/student-fees.php?pay=".$fee['fee_id'], $qrFile, 'L', 4, 2);
            }
        ?>
            <img src="<?= $qrFile ?>" alt="Scan to Pay" class="qr">
        <?php else: ?>
            <span>✔</span>
        <?php endif; ?>
    </td>
    <td>
        <?php if(($fee['payment_status'] ?? 'Pending') === 'Pending'): ?>
            <a href="student-fees.php?pay=<?php echo $fee['fee_id']; ?>">
                <button class="pay-btn"><i class="fas fa-credit-card"></i> Pay Now</button>
            </a>
        <?php else: ?>
            <span>✔ Paid</span>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
