<?php
// File path
$file = "data/applicants.json";

// Read applicants
$applicants = [];
if (file_exists($file)) {
    $applicants = json_decode(file_get_contents($file), true);
}

// Delete functionality
if (isset($_GET['delete'])) {
    $deleteIndex = $_GET['delete'];
    array_splice($applicants, $deleteIndex, 1);
    file_put_contents($file, json_encode($applicants, JSON_PRETTY_PRINT));
    header("Location: view.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Applicants</title>
    <link rel="stylesheet" href="style.css">

    <style>
        /* Additional styling specific to view.php */

        .table-container {
            width: 90%;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.08);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #fff;
        }

        th {
            background: #8b5a2b; /* chocolate */
            padding: 12px;
            font-size: 17px;
            border-radius: 6px;
        }

        td {
            padding: 12px;
            background: rgba(255,255,255,0.1);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .delete-btn {
            padding: 6px 12px;
            background: #d9534f;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .delete-btn:hover {
            background: #b72f2c;
        }

        .back-btn {
            display: inline-block;
            margin: 20px;
            background: #d9a066;
            padding: 10px 18px;
            text-decoration: none;
            color: #1e1209;
            border-radius: 8px;
            font-weight: bold;
        }

        .back-btn:hover {
            background: #c28d4e;
        }

        h2 {
            text-align: center;
            color: #d9a066;
        }
    </style>
</head>

<body>

<a href="index.php" class="back-btn">⬅ Back to Registration</a>

<h2>Registered Applicants</h2>

<div class="table-container">
    <table>
        <tr>
            <th>SL No</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Course</th>
            <th>Action</th>
        </tr>

        <?php if (count($applicants) > 0): ?>
            <?php foreach ($applicants as $index => $applicant): ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><?php echo $applicant["name"]; ?></td>
                    <td><?php echo $applicant["email"]; ?></td>
                    <td><?php echo $applicant["phone"]; ?></td>
                    <td><?php echo $applicant["course"]; ?></td>
                    <td>
                        <a class="delete-btn" href="view.php?delete=<?php echo $index; ?>"
                           onclick="return confirm('Are you sure you want to delete this applicant?')">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align:center; padding:20px;">
                    No applicants found.
                </td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
