
<?php
// Get current hour
$hour = (int)date("H");

// Determine greeting
if ($hour < 12) {
    $greeting = "Good Morning!";
} elseif ($hour < 18) {
    $greeting = "Good Afternoon!";
} else {
    $greeting = "Good Evening!";
}

// Get day of the week
$day = date("l");

// Calculate remaining days in the month
$today = new DateTime();
$lastDay = new DateTime($today->format("Y-m-t"));

$remainingDays = (int)$today->diff($lastDay)->format("%a");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome Page</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #dbeafe, #ede9fe);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .welcome-box {
            background: white;
            padding: 40px;
            width: 400px;
            text-align: center;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        h1 {
            color: #4f46e5;
        }

        .info {
            background: #f5f3ff;
            padding: 15px;
            margin-top: 15px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="welcome-box">

    <h1><?php echo $greeting; ?></h1>

    <p>Welcome to my PHP website!</p>

    <div class="info">
        <strong>Today:</strong>
        <?php echo $day; ?>
    </div>

    <div class="info">
        <strong>Days remaining in this month:</strong>
        <?php echo $remainingDays; ?>
    </div>

    <div class="info">
        <strong>Current time:</strong>
        <?php echo date("H:i:s"); ?>
    </div>

</div>

</body>
</html>
