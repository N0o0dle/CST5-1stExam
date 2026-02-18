

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css"/><?php
$error = "";
$usage = 0;
$rate = 0;
$total = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $prev = floatval($_POST["preread"]);
    $curr = floatval($_POST["curread"]);
    $type = $_POST["type"];

    if ($curr < $prev) {
        $error = "Invalid Reading: Current reading cannot be lower than previous.";
    } else {

        $usage = $curr - $prev;

        if ($usage <= 200) {
            $rate = 10.00;
        } else {
            $rate = 15.00;
        }

        $total = $usage * $rate;

        if ($type == "Commercial") {
            $total += 500;
        }
    }
}
?>

    <title>Electric Bill App</title>
</head>
<body>
    <div class="container">
        <h1>Eco-Friendly Electric Bill App</h1>

        <div class="data">
            <form method="POST" action="">
                <label>Customer Name</label><br>
                <input type="text" name="name" required><br><br>

                <label>Previous Reading (kWh):</label><br>
                <input type="number" name="preread" required><br><br>

                <label>Current Reading (kWh): </label><br>
                <input type="number" name="curread" required><br><br>

                <label>Customer Type</label><br>
                <select name="type">
                    <option value="Residential">Residential</option>
                    <option value="Commercial">Commercial</option>
                </select><br><br>

                <button type="submit">Calculate Bill</button>
            </form>

        </div>
    </div>

    <div class="bill">
            <?php if ($error): ?>
                <p style="color:red; font-weight:bold;">
                    <?php echo $error; ?>
                </p>
                <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
                    <h2>Bill Summary</h2>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
                    <p><strong>Customer Type:</strong> <?php echo $type; ?></p>
                    <p><strong>Usage:</strong> <?php echo $usage; ?> kWh</p>
                    <p><strong>Rate per kWh:</strong> ₱<?php echo number_format($rate, 2); ?></p>
                    <p><strong>Total Bill:</strong> ₱<?php echo number_format($total, 2); ?></p>
                <?php endif; ?>
            </div>

</body>
</html>



