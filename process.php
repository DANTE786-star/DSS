<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

/* -----------------------
   DATABASE CONNECTION
------------------------*/
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dss";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

/* -----------------------
   INPUT
------------------------*/
$math    = intval($_POST['math'] ?? 0);
$english = intval($_POST['english'] ?? 0);
$science = intval($_POST['science'] ?? 0);
$social  = intval($_POST['social'] ?? 0);

/* -----------------------
   TOTAL
------------------------*/
$total = $math + $english + $science + $social;

/* -----------------------
   PATHWAY LOGIC
------------------------*/
if ($total >= 300) {
    $pathway = "STEM Pathway";
} elseif ($total >= 200 && $total <= 299) {
    $pathway = "Business & Humanities Pathway";
} else {
    $pathway = "Technical & Vocational Pathway";
}

/* -----------------------
   SAVE TO DATABASE
------------------------*/
$stmt = $conn->prepare(
    "INSERT INTO results (math, english, science, social, total, pathway)
     VALUES (?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "iiiiis",
    $math,
    $english,
    $science,
    $social,
    $total,
    $pathway
);

$stmt->execute();

/* -----------------------
   RETURN RESULT
------------------------*/
echo json_encode([
    "total" => $total,
    "pathways" => [$pathway]
]);
