
<?php
$student = [
    "name" => "Muskan Tariq",
    "roll_number" => "Not Provided",
    "registration_number" => "Not Provided",
    "class" => "Not Provided",
    "department" => "Not Provided",
    "institute" => "Not Provided",
    "email" => "Not Provided",
    "phone" => "Not Provided",
    "address" => "Not Provided"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information - Muskan Tariq</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="profile-card">

        <div class="profile-header">
            <div class="avatar">MT</div>
            <h1><?php echo htmlspecialchars($student["name"]); ?></h1>
            <p>Student Profile</p>
        </div>

        <h2>Personal & Academic Information</h2>

        <div class="student-info">

            <?php foreach ($student as $key => $value): ?>
                <div class="info-item">
                    <span>
                        <?php
                        echo htmlspecialchars(
                            ucwords(str_replace("_", " ", $key))
                        );
                        ?>
                    </span>

                    <strong>
                        <?php echo htmlspecialchars($value); ?>
                    </strong>
                </div>
            <?php endforeach; ?>

        </div>

        <button id="printButton" onclick="window.print()">
            Print Student Profile
        </button>

    </div>
</div>

<script src="script.js"></script>

</body>
</html>
