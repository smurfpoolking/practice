<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $language = $_POST["language"];
    $level = $_POST["level"];
    $description = $_POST["description"];

    $image = time() . "_" . $_FILES["image"]["name"];

    move_uploaded_file(
        $_FILES["image"]["tmp_name"],
        "../course_images/" . $image
    );

    $database = new Database();
    $connection = $database->getConnection();

    $sql = "
    INSERT INTO Languages
    (Name, Level, Description, Image)
    VALUES (?, ?, ?, ?)";

    $statement = $connection->prepare($sql);

    $statement->execute([
        $language,
        $level,
        $description,
        $image
    ]);

    header("Location: ../admin.php");
    exit();
}