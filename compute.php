<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect data using POST method
    $name = htmlspecialchars($_POST['StudentName']);
    $cat1 = $_POST['CAT1'];
    $cat2 = $_POST['CAT2'];
    $assignment = $_POST['Assignment'];

    $errors = [];

    // 1. Verify that all inputs are numeric
    if (!is_numeric($cat1) || !is_numeric($cat2) || !is_numeric($assignment)) {
        $errors[] = "Error: All score fields must contain numeric values.";
    } else {
        // 2. Ensure no score exceeds its maximum weight
        if ($cat1 < 0 || $cat1 > 15) {
            $errors[] = "Error: CAT 1 score must be between 0 and 15.";
        }
        if ($cat2 < 0 || $cat2 > 15) {
            $errors[] = "Error: CAT 2 score must be between 0 and 15.";
        }
        if ($assignment < 0 || $assignment > 10) {
            $errors[] = "Error: Assignment score must be between 0 and 10.";
        }
    }

    // Process if there are no validation errors
    if (empty($errors)) {
        $total = $cat1 + $cat2 + $assignment;
        echo "<h3>Performance Summary</h3>";
        echo "Student: " . $name . "<br>";
        echo "Final Score: " . $total . " / 40";
    } else {
        // Display validation errors
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
        echo "<a href='input.php'>Return to form</a>";
    }
} else {
    echo "Invalid request method.";
}
?>
