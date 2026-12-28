
<?php
require_once __DIR__ . "/db_connect.php";

function formatDate($date) {
    if (empty($date)) {
        return "Not announced";
    }

    $timestamp = strtotime($date);
    return $timestamp ? date("d M Y", $timestamp) : "Not announced";
}

function formatFees($fee) {
    return number_format((float)$fee) . " Tk";
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// ULAB has PrivateUniID = 2
$sql = "SELECT * FROM Private_Uni WHERE PrivateUniID = 2";
$result = $conn->query($sql);

if (!$result) {
    die("Database query failed: " . $conn->error);
}

$university = $result->fetch_assoc();

if (!$university) {
    die("University information not found in database.");
}

// Department names and database columns
$departments = [
    "CSE" => "CSE(T.E)",
    "EEE" => "EEE(T.E)",
    "BBA" => "BBA(T.E)",
    "English" => "English(T.E)",
    "Economics" => "Economics(T.E)",
    "MSJ" => "MSJ(T.E)"
];

// Split faculty names from the database
$faculties = array_filter(
    array_map('trim', explode(',', $university['Faculties']))
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($university['University Name']); ?></title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="container">

    <h3><?php echo e($university['University Name']); ?></h3>

    <div class="main">

        <div class="information">

            <p>
                Application Start Date:
                <?php echo formatDate($university['Application Start Date']); ?>
            </p>

            <p>
                Application End Date:
                <?php echo formatDate($university['Application Ending Date']); ?>
            </p>

            <p>
                Exam Date:
                <?php echo formatDate($university['Exam Date']); ?>
            </p>

            <p>
                Result Date:
                <?php echo formatDate($university['Result Date']); ?>
            </p>

            <p>
                Application Fees:
                <?php echo formatFees($university['Application Fees']); ?>
            </p>

            <p>Faculties:</p>

            <?php foreach ($faculties as $faculty): ?>
                <p><?php echo e($faculty); ?></p>
            <?php endforeach; ?>

        </div>

        <div class="eligibility">

            <h4>Program Details</h4>

            <label for="department">Department:</label>

            <select
                id="department"
                onchange="showFees()"
                data-application-fee="<?php echo e($university['Application Fees']); ?>"
            >
                <option value="">Select Department</option>

                <?php foreach ($departments as $name => $column): ?>

                    <?php if ((float)$university[$column] > 0): ?>

                        <option
                            value="<?php echo e($name); ?>"
                            data-fees="<?php echo e($university[$column]); ?>"
                        >
                            <?php echo e($name); ?>
                        </option>

                    <?php endif; ?>

                <?php endforeach; ?>

            </select>

            <p id="fees">Total Fees:</p>

            <button onclick="apply()">Apply</button>

        </div>

    </div>

    <button class="back" onclick="history.back()">Back</button>

</div>

<script src="ulab.js"></script>

</body>
</html>

<?php
$conn->close();
?>
