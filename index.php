<?php
session_start();

// Initialize session array if not exists
if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (count($_SESSION['students']) < 20) {

        $marks = trim($_POST['marks']);

        // Validate marks
        if (is_numeric($marks) && $marks >= 0 && $marks <= 100) {

            $status = ($marks >= 80)
                ? "Eligible for Scholarship"
                : "Not Eligible";

            $_SESSION['students'][] = [
                "marks" => $marks,
                "status" => $status
            ];
        }
    }
}

$totalStudents = count($_SESSION['students']);
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Scholarship Eligibility System</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">
    <h1>Student Name : Touseeq Haider</h1>
    <h1> St Id : BC250225542</h1>

    <h1>Student Scholarship Eligibility Management System</h1>

    <div class="counter">
        Students Entered:
        <strong><?php echo $totalStudents; ?> / 20</strong>
    </div>

    <?php if ($totalStudents < 20) { ?>

        <form method="POST" action="">

            <label>Enter Student Marks</label>

            <input
                type="number"
                name="marks"
                min="0"
                max="100"
                required
                placeholder="Enter marks between 0 and 100">

            <button type="submit">
                Submit
            </button>

        </form>

    <?php } ?>



    <?php if ($totalStudents == 20) { ?>

        <h2>Scholarship Eligible Students</h2>

        <table>

            <tr>
                <th>Serial Number</th>
                <th>Marks</th>
            </tr>

            <?php

            $serial = 1;

            foreach ($_SESSION['students'] as $student) {

                if ($student['status'] == "Eligible for Scholarship") {

                    echo "<tr>";
                    echo "<td>".$serial++."</td>";
                    echo "<td>".$student['marks']."</td>";
                    echo "</tr>";

                }

            }

            ?>

        </table>



        <h2>Not Eligible Students</h2>

        <table>

            <tr>
                <th>Serial Number</th>
                <th>Marks</th>
            </tr>

            <?php

            $serial = 1;

            foreach ($_SESSION['students'] as $student) {

                if ($student['status'] == "Not Eligible") {

                    echo "<tr>";
                    echo "<td>".$serial++."</td>";
                    echo "<td>".$student['marks']."</td>";
                    echo "</tr>";

                }

            }

            ?>

        </table>

        <br>

        <a href="reset.php">
            <button class="reset-btn">
                Reset All
            </button>
        </a>

    <?php } ?>

</div>

</body>
</html>