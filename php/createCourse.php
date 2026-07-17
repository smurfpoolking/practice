<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $language = trim($_POST["language"] ?? "");
    $level = trim($_POST["level"] ?? "");
    $description = trim($_POST["description"] ?? "");

    $course1_name = trim($_POST["course1_name"] ?? "");
    $course1_duration = trim($_POST["course1_duration"] ?? "");
    $course1_type = trim($_POST["course1_type"] ?? "");
    $course1_price = trim($_POST["course1_price"] ?? "");

    $course2_name = trim($_POST["course2_name"] ?? "");
    $course2_duration = trim($_POST["course2_duration"] ?? "");
    $course2_type = trim($_POST["course2_type"] ?? "");
    $course2_price = trim($_POST["course2_price"] ?? "");

    if (
        $language === "" || $level === "" || $description === "" ||
        $course1_name === "" || $course1_duration === "" || $course1_type === "" || $course1_price === "" ||
        $course2_name === "" || $course2_duration === "" || $course2_type === "" || $course2_price === ""
    ) {
        die("Заполни все поля.");
    }

    if (!isset($_FILES["image"]) || $_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
        die("Ошибка загрузки изображения.");
    }

    $image = time() . "_" . basename($_FILES["image"]["name"]);
    $uploadPath = "../course_images/" . $image;

    if (!move_uploaded_file($_FILES["image"]["tmp_name"], $uploadPath)) {
        die("Не удалось сохранить изображение.");
    }

    $database = new Database();
    $connection = $database->getConnection();

    $sql = "
        INSERT INTO CourseCards (
            Language,
            Level,
            Description,
            Course1Name,
            Course1Duration,
            Course1Type,
            Course1Price,
            Course2Name,
            Course2Duration,
            Course2Type,
            Course2Price,
            Image
        )
        VALUES
        (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ";

    $statement = $connection->prepare($sql);
    $statement->execute([
        $language,
        $level,
        $description,
        $course1_name,
        $course1_duration,
        $course1_type,
        $course1_price,
        $course2_name,
        $course2_duration,
        $course2_type,
        $course2_price,
        $image
    ]);

    header("Location: ../admin.php?success=1");
    exit();
}
?>