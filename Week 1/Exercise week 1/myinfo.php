
<?php
$fullName = "Pham Nguyen Nguyen Anh";
$dateOfBirth = "09/111/2005";
$hometown = "Hanoi, Vietnam";
$hobbies = "Listening to music, Drawing, Playing Games";

$accessDate = date("d/m/Y");
$accessTime = date("H:i:s");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Personal Information</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            margin: 0;
            padding: 50px 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #2563eb;
        }

        .info {
            padding: 15px;
            margin: 12px 0;
            background: #eff6ff;
            border-radius: 8px;
        }

        .label {
            font-weight: bold;
            color: #1e40af;
        }

        .access {
            text-align: center;
            margin-top: 25px;
            color: #64748b;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>My Personal Information</h1>

    <div class="info">
        <span class="label">Full Name:</span>
        <?php echo htmlspecialchars($fullName); ?>
    </div>

    <div class="info">
        <span class="label">Date of Birth:</span>
        <?php echo htmlspecialchars($dateOfBirth); ?>
    </div>

    <div class="info">
        <span class="label">Hometown:</span>
        <?php echo htmlspecialchars($hometown); ?>
    </div>

    <div class="info">
        <span class="label">Hobbies:</span>
        <?php echo htmlspecialchars($hobbies); ?>
    </div>

    <div class="access">
        Access Date: <?php echo $accessDate; ?><br>
        Access Time: <?php echo $accessTime; ?>
    </div>

</div>

</body>
</html>
