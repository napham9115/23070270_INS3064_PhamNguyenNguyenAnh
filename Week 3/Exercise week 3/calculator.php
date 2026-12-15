
<?php
$result = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST["num1"] ?? "";
    $num2 = $_POST["num2"] ?? "";
    $operation = $_POST["operation"] ?? "";

    if (!is_numeric($num1) || !is_numeric($num2)) {
        $error = "Please enter valid numbers.";
    } else {
        $num1 = (float)$num1;
        $num2 = (float)$num2;

        switch ($operation) {
            case "add":
                $result = $num1 + $num2;
                break;

            case "subtract":
                $result = $num1 - $num2;
                break;

            case "multiply":
                $result = $num1 * $num2;
                break;

            case "divide":
                if ($num2 == 0) {
                    $error = "Cannot divide by zero.";
                } else {
                    $result = $num1 / $num2;
                }
                break;

            default:
                $error = "Invalid operation.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Calculator</title>
</head>
<body>
    <h2>Simple Calculator</h2>

    <form method="POST">
        <input type="number" step="any" name="num1"
        placeholder="First number" required>

        <select name="operation">
            <option value="add">Addition (+)</option>
            <option value="subtract">Subtraction (-)</option>
            <option value="multiply">Multiplication (*)</option>
            <option value="divide">Division (/)</option>
        </select>

        <input type="number" step="any" name="num2"
        placeholder="Second number" required>

        <button type="submit">Calculate</button>
    </form>

    <?php if ($error): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php elseif ($result !== ""): ?>
        <h3>Result: <?= $result ?></h3>
    <?php endif; ?>
</body>
</html>
