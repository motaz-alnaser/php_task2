<?php
session_start();

if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

if (isset($_POST['add'])) {
    $task = trim($_POST['task']);
    if ($task != '') {
        $_SESSION['tasks'][] = $task;
    }
}

if (isset($_GET['delete'])) {
    $index = $_GET['delete'];
    unset($_SESSION['tasks'][$index]);
    $_SESSION['tasks'] = array_values($_SESSION['tasks']); // إعادة ترتيب الفهارس
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>To Do List</title>
</head>
<body>

<h2>To Do List</h2>

<form method="post">
    <input type="text" name="task" placeholder="Enter new task" required>
    <button type="submit" name="add">Add Task</button>
</form>

<h3>My Tasks</h3>

<ul>
    <?php foreach ($_SESSION['tasks'] as $index => $task): ?>
        <li>
            <?php echo htmlspecialchars($task); ?>
            <a href="?delete=<?php echo $index; ?>">❌</a>
        </li>
    <?php endforeach; ?>
</ul>

</body>
</html>
