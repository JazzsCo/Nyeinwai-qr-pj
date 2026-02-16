<?php
require __DIR__ . '/../vendor/autoload.php';

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $text = $_POST["text"];
    $filename = "qr_" . time() . ".png";

    $result = Builder::create()
        ->writer(new PngWriter())
        ->data($text)
        ->size(300)
        ->margin(10)
        ->build();

    $result->saveToFile(__DIR__ . "/output/" . $filename);
}
?>

<!DOCTYPE html>
<html>
<body>
<h1>Create QR Code</h1>

<form method="POST">
    <input type="text" name="text" placeholder="Enter text" required>
    <button type="submit">Generate</button>
</form>

<?php if (isset($filename)): ?>
    <h3>Generated QR:</h3>
    <img src="output/<?= $filename ?>" width="200">
<?php endif; ?>

</body>
</html>