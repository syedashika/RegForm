<?php
// Create data folder if not exists
if (!file_exists("data")) {
    mkdir("data", 0777, true);
}

$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $course = htmlspecialchars($_POST["course"]);

    $newApplicant = [
        "name" => $name,
        "email" => $email,
        "phone" => $phone,
        "course" => $course
    ];

    $file = "data/applicants.json";

    if (!file_exists($file)) {
        file_put_contents($file, json_encode([$newApplicant], JSON_PRETTY_PRINT));
    } else {
        $data = json_decode(file_get_contents($file), true);
        $data[] = $newApplicant;
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
    }

    $success = "Registered Successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Registration</title>
    <link rel="stylesheet" href="style.css">

    <!-- jQuery (Required for burst effect) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body>

<div class="container">
    <h2>Online Registration Form</h2>

    <?php if ($success): ?>
        <div class="success-burst">
            🎉 <?php echo $success; ?> 🎉
        </div>

        <script>
            $(document).ready(function () {
                $(".success-burst").fadeIn(300).delay(1600).fadeOut(300);
            });
        </script>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Phone</label>
        <input type="text" name="phone" required>

        <label>Course</label>
        <select name="course" required>
            <option value="">-- Select Course --</option>
            <option value="Computer Science">Computer Science</option>
            <option value="Information Science">Information Science</option>
            <option value="Electronics">Electronics</option>
            <option value="Mechanical">Mechanical</option>
        </select>

        <button type="submit" class="btn-submit">Submit</button>
    </form>

    <a href="view.php" class="btn-view">View Applicants</a>
</div>

</body>
</html>
