
<?php
$height = 1.70;  // meters
$weight = 65;    // kg

// Calculate BMI
$bmi = $weight / ($height * $height);
$bmi = round($bmi, 2);

// Assessment
if ($bmi < 18.5) {
    $assessment = "Underweight";
} elseif ($bmi < 25) {
    $assessment = "Normal";
} elseif ($bmi < 30) {
    $assessment = "Overweight";
} else {
    $assessment = "Obese";
}

// Display result
echo "Height: $height m<br>";
echo "Weight: $weight kg<br>";
echo "BMI: $bmi<br>";
echo "Assessment: $assessment";
?>
