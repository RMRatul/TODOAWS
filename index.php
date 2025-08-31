<?php
// ===== Database Connection =====
// For XAMPP local, uncomment these lines:
// $servername = "localhost";
// $username = "root";
// $password = "";
// $dbname = "todolist";

// For AWS EC2, uncomment these lines and comment the above:
// $servername = "localhost";
// $username = "todo_user";
// $password = "Ratul123";
// $dbname = "todolist";

// Choose credentials depending on environment:
$servername = "localhost";
$username = "todo_user";  // change to 'root' and password "" if using XAMPP
$password = "Ratul123";   // change to "" if using XAMPP
$dbname = "todolist";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// ===== Add Task =====
if (isset($_POST["addtask"])) {
    $task = $conn->real_escape_string($_POST["task"]);
    $conn->query("INSERT INTO tasks (task) VALUES ('$task')");
    header("Location: index.php");
    exit;
}

// ===== Delete Task =====
if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    $conn->query("DELETE FROM tasks WHERE id = '$id'");
    header("Location: index.php");
    exit;
}

// ===== Mark Task as Completed =====
if (isset($_GET["complete"])) {
    $id = (int)$_GET["complete"];
    $conn->query("UPDATE tasks SET status ='completed' WHERE id = '$id'");
    header("Location: index.php");
    exit;
}

// ===== Fetch All Tasks =====
$result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="wrapper">
        <div class="todo-card">
            <h1 class="title">My Todo List</h1>
            <form action="index.php" method="post" class="task-form">
                <input type="text" name="task" placeholder="Enter a new task..." required>
                <button type="submit" name="addtask">Add</button>
            </form>
            <ul class="task-list">
                <?php while($row = $result->fetch_assoc()): ?>
                    <li class="task-item <?php echo $row['status']; ?>">
                        <span class="task-text"><?php echo htmlspecialchars($row["task"]); ?></span>
                        <div class="task-actions">
                            <a href="index.php?complete=<?php echo $row['id']; ?>" class="btn complete">Complete</a>
                            <a href="index.php?delete=<?php echo $row['id']; ?>" class="btn delete">Delete</a>
                        </div>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>
</body>
</html>
