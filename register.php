
<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$name = trim($_POST["name"] ?? "");
$usn = trim($_POST["usn"] ?? "");
$email = trim($_POST["email"] ?? "");
$mobile = trim($_POST["mobile"] ?? "");
$dob = $_POST["dob"] ?? "";
$gender = $_POST["gender"] ?? "";
$address = trim($_POST["address"] ?? "");
$department = $_POST["department"] ?? "";
$year = $_POST["year_of_study"] ?? "";
$password = $_POST["password"] ?? "";

$allowedGenders = ["Male", "Female", "Other"];

$allowedDepartments = [
    "CSE", "ISE", "ECE", "EEE", "ME", "Civil"
];

$allowedYears = [
    "1st Year", "2nd Year", "3rd Year", "4th Year"
];

$birthDate = DateTime::createFromFormat("!Y-m-d", $dob);

if (
    $name === "" ||
    strlen($name) > 100 ||
    $usn === "" ||
    strlen($usn) > 20 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match("/^[0-9]{10}$/", $mobile) ||
    !$birthDate ||
    $birthDate->format("Y-m-d") !== $dob ||
    $birthDate > new DateTime("today") ||
    !in_array($gender, $allowedGenders, true) ||
    $address === "" ||
    strlen($address) > 1000 ||
    !in_array($department, $allowedDepartments, true) ||
    !in_array($year, $allowedYears, true) ||
    strlen($password) < 8 ||
    strlen($password) > 72
) {
    die("Invalid details. Please go back and check the form.");
}

$hashedPassword = password_hash(
    $password,
    PASSWORD_DEFAULT
);

try {

    $sql = "INSERT INTO students
    (name, usn, email, mobile, dob, gender, address,
    department, year_of_study, password)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $name,
        $usn,
        $email,
        $mobile,
        $dob,
        $gender,
        $address,
        $department,
        $year,
        $hashedPassword
    ]);

    $safeName = htmlspecialchars(
        $name,
        ENT_QUOTES,
        "UTF-8"
    );

    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Registration Successful</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
        <div class='container' style='padding:40px;text-align:center;'>
            <h2>Registration Successful!</h2>
            <p>Welcome, $safeName.</p>
            <p>Your application has been submitted successfully.</p>
            <br>
            <a href='index.php'>Back to Registration</a>
        </div>
    </body>
    </html>
    ";

} catch (PDOException $e) {

    if ($e->getCode() === "23000") {
        echo "This USN is already registered.";
    } else {
        echo "Registration failed. Please try again later.";
    }

}

?>
