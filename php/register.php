<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $password = $_POST["password"];
    $repeat_password = $_POST["repeat_password"];

    if ($password != $repeat_password)
    {
        die("Passwords do not match.");
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    $database = new Database();
    $connection = $database->getConnection();
    $check = $connection->prepare(
    "SELECT ID_Users FROM Users WHERE Email = ?"
);

$check->execute([$email]);

if ($check->fetch())
{
    die("User with this email already exists.");
}
        $sql = "INSERT INTO Users
    (ID_Access_rights, Full_name, Email, Phone, Password)
    VALUES
    (2, ?, ?, ?, ?)";

    $statement = $connection->prepare($sql);

    $statement->execute([
        $full_name,
        $email,
        $phone,
        $password
    ]);

    header("Location: ../login.php");
    exit();

}

?>