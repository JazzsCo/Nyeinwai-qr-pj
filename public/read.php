<?php
require __DIR__ . '/../vendor/autoload.php';
use Zxing\QrReader;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $file = $_FILES["qrfile"]["tmp_name"];
    $qrcode = new QrReader($file);
    $text = $qrcode->text();
}
?>
<!DOCTYPE html>
<html>
<body>

<h1>Read QR Code</h1>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="qrfile" required>
    <button type="submit">Decode</button>
</form>

<?php if (isset($text)): ?>
    <h3>Decoded Text:</h3>
    <p><?= htmlspecialchars($text) ?></p>
<?php endif; ?>

</body>
</html>