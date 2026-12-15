
<?php
// Function to check prime number
function isPrime($n) {
    if ($n < 2) {
        return false;
    }

    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) {
            return false;
        }
    }

    return true;
}

// Print prime numbers from 1 to 100
echo "<h2>Prime Numbers from 1 to 100</h2>";

for ($n = 1; $n <= 100; $n++) {
    if (isPrime($n)) {
        echo $n . " ";
    }
}
?>
