<?php
session_start();

if (!isset($_SESSION["user_id"])) {

    header("Location: register.php?register=1");
    exit();
}

header("Location: courses.php?purchase=success");
exit();