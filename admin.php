<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Quasar Admin</title>

<link rel="stylesheet" href="styles.css">

</head>

<body>

<header class="topbar">
<div class="container nav">

<a class="logo" href="index.php">
<span class="logo-red">Q</span>uasar
</a>

</div>
</header>

<section class="section">

<div class="container" style="max-width:900px;">

<div class="card">

<h2>Create new language</h2>

<form
action="php/createCourse.php"
method="POST"
enctype="multipart/form-data"
class="form">

<input
class="input"
type="text"
name="language"
placeholder="Example: English"
required>

<input
class="input"
type="text"
name="level"
placeholder="Example: A1-C1"
required>

<textarea
class="input"
name="description"
placeholder="Grammar, speaking practice and exam preparation."
required></textarea>

<br>

<h3>Course №1</h3>

<input
class="input"
type="text"
name="course1_name"
placeholder="English Starter"
required>

<input
class="input"
type="text"
name="course1_duration"
placeholder="8 weeks"
required>

<input
class="input"
type="text"
name="course1_type"
placeholder="2 times a week"
required>

<input
class="input"
type="number"
step="0.01"
name="course1_price"
placeholder="49"
required>

<br>

<h3>Course №2</h3>

<input
class="input"
type="text"
name="course2_name"
placeholder="English Speaking"
required>

<input
class="input"
type="text"
name="course2_duration"
placeholder="10 weeks"
required>

<input
class="input"
type="text"
name="course2_type"
placeholder="Speaking Club"
required>

<input
class="input"
type="number"
step="0.01"
name="course2_price"
placeholder="69"
required>

<br>

<h3>Cover image</h3>

<input
type="file"
name="image"
required>

<br><br>

<button
class="btn btn-primary"
type="submit">

Create language

</button>

</form>

</div>

</div>

</section>

</body>

</html>