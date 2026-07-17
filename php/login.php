<?php

session_start();

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $database = new Database();
    $connection = $database->getConnection();

    $sql = "SELECT * FROM Users WHERE Email = ?";

    $statement = $connection->prepare($sql);
    $statement->execute([$email]);

    $user = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$user)
    {
        die("User not found.");
    }

    if (!password_verify($password, $user["Password"]))
    {
        die("Wrong password.");
    }

    $_SESSION["user_id"] = $user["ID_Users"];
    $_SESSION["user_name"] = $user["Full_name"];

    header("Location: ../index.php");
    exit();
}
?>