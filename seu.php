
<?php
require_once __DIR__ . "/db_connect.php";

// Get SEU information from database
$sql = "SELECT * FROM Private_Uni WHERE PrivateUniID = 10";
$result = $conn->query($sql);

if (!$result) {
    die("Database query failed: " . $conn->error);
}

$university = $result->fetch_assoc();

if (!$university) {
    die("SEU information not found in database.");
}

// Department names and database columns
$departments = [
    "CSE" => "CSE(T.E)",
    "EEE" => "EEE(T.E)",
    "Architecture" => "Architecture(T.E)",
    "BBA" => "BBA(T.E)",
    "English" => "English(T.E)",
    "Economics" => "Economics(T.E)",
    "Pharmacy" => "Pharmacy(T.E)",
    "LLB" => "LLB(T.E)"
];

// Format dates
function formatDate($date) {
    if (empty($date)) {
        return "Not announced";
    }

    $timestamp = strtotime($date);

    return $timestamp ? date("d M Y", $timestamp) : "Not announced";
}

// Format fees
function formatFees($fee) {
    return number_format((float)$fee) . " Tk";
}

// Escape output
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>South East University</title>

    <link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="container">

    <h3><?php echo e(trim($university['University Name'])); ?></h3>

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

            <p>
                Faculties:
                <?php echo e(trim($university['Faculties'])); ?>
            </p>

            <p>Departments and Total Course Fees:</p>

            <?php foreach ($departments as $department => $column): ?>

                <?php if ((float)$university[$column] > 0): ?>

                    <p>
                        <?php echo e($department); ?>:
                        <?php echo formatFees($university[$column]); ?>
                    </p>

                <?php endif; ?>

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

                <?php foreach ($departments as $department => $column): ?>

                    <?php if ((float)$university[$column] > 0): ?>

                        <option
                            value="<?php echo e($department); ?>"
                            data-fees="<?php echo e($university[$column]); ?>"
                        >
                            <?php echo e($department); ?>
                        </option>

                    <?php endif; ?>

                <?php endforeach; ?>

            </select>

            <p id="fees">Total Fees:</p>

            <br>

            <button onclick="apply()">Apply</button>

        </div>

    </div>

    <button class="back" onclick="history.back()">Back</button>

</div>

<script src="seu.js"></script>

</body>
</html>

<?php
$conn->close();
?>
