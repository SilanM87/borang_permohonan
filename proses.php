<?php
require __DIR__ . "/config.php";

// Elak mysqli melempar exception supaya mesej ralat mesra pengguna boleh dipaparkan
mysqli_report(MYSQLI_REPORT_OFF);

session_start();

const COOKIE_NAME = "form_data";
const COOKIE_TTL  = 60; // saat - cookies tamat tempoh selepas 1 minit (untuk demo)

$modes = ["session", "cookies", "mysql"];

// Mod simpanan dipilih melalui butang (GET) atau medan tersembunyi (POST)
$mode = $_POST["mode"] ?? $_GET["mode"] ?? "session";
if (!in_array($mode, $modes, true)) {
    $mode = "session";
}

$submitted = isset($_GET["saved"]);
$error = "";
$name = "";
$email = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = trim($_POST["name"] ?? "");
    $email   = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name === "" || $email === "" || $message === "") {
        $error = "Sila lengkapkan semua ruangan.";
    } elseif (strlen($name) > 100 || strlen($email) > 150) {
        $error = "Nama atau emel terlalu panjang.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Sila masukkan alamat emel yang sah.";
    } else {
        $data = ["name" => $name, "email" => $email, "message" => $message];
        $ok = false;

        if ($mode === "session") {
            // Hilang selepas browser ditutup
            $_SESSION["form_data"] = $data;
            $ok = true;
        } elseif ($mode === "cookies") {
            // Hilang selepas tamat tempoh
            $ok = setcookie(COOKIE_NAME, json_encode($data), [
                "expires"  => time() + COOKIE_TTL,
                "path"     => "/",
                "httponly" => true,
                "samesite" => "Lax",
            ]);
        } else {
            // MySQL: data kekal - sentiasa INSERT rekod baharu
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            if ($conn->connect_error) {
                error_log("DB connect error: " . $conn->connect_error);
            } else {
                $conn->set_charset("utf8mb4");
                $stmt = $conn->prepare(
                    "INSERT INTO messages (name, email, message) VALUES (?, ?, ?)"
                );
                if (!$stmt) {
                    error_log("Prepare error: " . $conn->error);
                } else {
                    $stmt->bind_param("sss", $name, $email, $message);
                    $ok = $stmt->execute();
                    if (!$ok) {
                        error_log("Execute error: " . $stmt->error);
                    }
                    $stmt->close();
                }
                $conn->close();
            }
        }

        if ($ok) {
            // Post-Redirect-Get: elak hantar semula bila refresh
            header("Location: " . $_SERVER["PHP_SELF"] . "?mode=" . $mode . "&saved=1");
            exit;
        }
        $error = ($mode === "mysql")
            ? "Pangkalan data tidak dapat disambungkan atau data tidak dapat disimpan."
            : "Data tidak dapat disimpan.";
    }
}

// Data tersimpan untuk dipaparkan mengikut mod
$stored = null;
$records = [];

if ($mode === "session") {
    $stored = $_SESSION["form_data"] ?? null;
} elseif ($mode === "cookies") {
    $decoded = json_decode($_COOKIE[COOKIE_NAME] ?? "", true);
    if (is_array($decoded) && isset($decoded["name"], $decoded["email"], $decoded["message"])) {
        $stored = [
            "name"    => (string) $decoded["name"],
            "email"   => (string) $decoded["email"],
            "message" => (string) $decoded["message"],
        ];
    }
} else {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$conn->connect_error) {
        $conn->set_charset("utf8mb4");
        $res = $conn->query(
            "SELECT name, email, message, created_at FROM messages ORDER BY id DESC LIMIT 5"
        );
        if ($res) {
            $records = $res->fetch_all(MYSQLI_ASSOC);
        }
        $conn->close();
    }
}

$notes = [
    "session" => "Session: data hilang selepas tutup browser",
    "cookies" => "Cookies: data hilang selepas tamat tempoh",
    "mysql"   => "MySQL: data kekal",
];
