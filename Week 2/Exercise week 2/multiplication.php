
<!DOCTYPE html>
<html>
<head>
    <title>Multiplication Table</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            text-align: center;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
        }

        th {
            background: #2563eb;
            color: white;
        }

        tr:nth-child(even) {
            background: #f1f5f9;
        }
    </style>
</head>
<body>

<h2>Multiplication Table (2 - 9)</h2>

<table>
    <tr>
        <th>x</th>
        <?php
        for ($i = 2; $i <= 9; $i++) {
            echo "<th>$i</th>";
        }
        ?>
    </tr>

    <?php
    for ($i = 1; $i <= 10; $i++) {
        echo "<tr>";
        echo "<th>$i</th>";

        for ($j = 2; $j <= 9; $j++) {
            $result = $i * $j;
            echo "<td>$result</td>";
        }

        echo "</tr>";
    }
    ?>
</table>

</body>
</html>
