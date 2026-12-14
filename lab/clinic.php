<?php
// ===== Task 1: connect to MySQL, create the database and select it =====
try {
    $conn = mysqli_connect("localhost", "root", "");
    mysqli_set_charset($conn, "utf8mb4");
    mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS clinic");
    mysqli_select_db($conn, "clinic");
} catch (mysqli_sql_exception $e) {
    die("Connection failed: " . $e->getMessage());
}

// ===== Task 2: create the patients table =====
$sql = "CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    department VARCHAR(50) NOT NULL
)";
mysqli_query($conn, $sql);

// ===== Task 3 (Create): insert four patients with a prepared statement =====
$patients = [
    ["Rahim Uddin", 45, "Medicine"],
    ["Nusrat Jahan", 28, "Dermatology"],
    ["Kamal Hossain", 62, "Orthopedics"],
    ["Tania Akter", 40, "Neurology"]
];

$stmt = mysqli_prepare($conn, "INSERT INTO patients (name, age, department) VALUES (?, ?, ?)");
foreach ($patients as $patient) {
    $name = $patient[0];
    $age = $patient[1];
    $department = $patient[2];
    mysqli_stmt_bind_param($stmt, "sis", $name, $age, $department);
    mysqli_stmt_execute($stmt);
    echo "New patient added. ID: " . mysqli_insert_id($conn) . "<br>";
}

// Helper function to print any patients result set as an HTML table
function showPatients($result): void {
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Name</th><th>Age</th><th>Department</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><td>" . $row["id"] . "</td><td>"
            . htmlspecialchars($row["name"]) . "</td><td>"
            . $row["age"] . "</td><td>"
            . htmlspecialchars($row["department"]) . "</td></tr>";
    }
    echo "</table>";
}

// ===== Task 4 (Read): show patients aged 40 or older using a prepared SELECT =====
$minAge = 40;
$stmt = mysqli_prepare($conn, "SELECT id, name, age, department FROM patients WHERE age >= ? ORDER BY id");
mysqli_stmt_bind_param($stmt, "i", $minAge);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

echo "<h3>Patients aged 40 or older</h3>";
showPatients($result);

// ===== Task 5 (Update): change the department of patient with id 1 to "Cardiology" =====
$id = 1;
$newDepartment = "Cardiology";
$stmt = mysqli_prepare($conn, "UPDATE patients SET department = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "si", $newDepartment, $id);
mysqli_stmt_execute($stmt);
echo "<p>" . mysqli_stmt_affected_rows($stmt) . " row updated</p>";

// ===== Task 6 (Delete): remove the patient with id 4 =====
$id = 4;
$stmt = mysqli_prepare($conn, "DELETE FROM patients WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
echo "<p>" . mysqli_stmt_affected_rows($stmt) . " row deleted</p>";

// ===== Task 7: show all patients, then close the connection =====
$allResult = mysqli_query($conn, "SELECT id, name, age, department FROM patients ORDER BY id");
echo "<h3>All patients after the update and delete</h3>";
showPatients($allResult);

mysqli_close($conn);
?>
