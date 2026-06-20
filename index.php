<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
</head>

<body>
    <h2>Task Manager Object Oriented Programming</h2>
</body>
<!-- Menu Starts Here -->
<div class="menu">
    <ul>
        <li><a href="todo.php">To Do</a></li>
        <li><a href="doing.php">Doing</a></li>
        <li><a href="done.php">Done</a></li>
        <li><a href="add_task.php">Add Task</a></li>
        <li><a href="view_tasks.php">View Tasks</a></li>
        <li><a href="update_task.php">Update Task</a></li>
        <li><a href="delete_task.php">Delete Task</a></li>
    </ul>
</div>
<!-- Menu Ends Here -->
<!-- Tasks Starts Here -->
<div class="all-tasks">
    <h3>Add Tasks Algorithms Starts Here</h3>
    <a href="<?php echo $_SERVER['PHP_SELF']; ?> ">Add Task</a>
    <!-- Add Tasks Algorithms Starts Here-->
    <!-- Web Form Element to add tasks -->
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <label for="task_name">Task Name:</label>
        <input type="text" id="task_name" name="task_name" required><br><br>
        <input type="text" id="task_description" name="task_description" placeholder="Task Description"><br><br>
        <input type="text" id="list_id" name="list_id" value="1"><br>
        <label for="priority">Priority:</label>
        <select id="priority" name="priority" required>
            <option value="High">High</option>
            <option value="Medium">Medium</option>
            <option value="Low">Low</option>
        </select><br><br>
        <label for="deadline">Deadline:</label>
        <input type="date" id="deadline" name="deadline" required><br><br>
        <input type="submit" name="add-task" value="Add Task">
    </form>
    <?php
    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Process the form data
        if (isset($_POST['add-task'])) {
            $task_name = $_POST['task_name'];
            $task_description = $_POST['task_description'];
            $list_id = $_POST['list_id'];
            $priority = $_POST['priority'];
            $deadline = $_POST['deadline'];
            // Here you can add code to save the task to a database or perform other actions
            echo "<p>Task '$task_name' with priority '$priority' and deadline '$deadline' has been added successfully!</p>";
            //connect to database and save the task
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "task_manager";
            $conn = new mysqli($servername, $username, $password, $dbname);
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            //secure the input data to prevent SQL injection
            $task_name = $conn->real_escape_string($task_name);
            $task_description = $conn->real_escape_string($task_description);
            $list_id = $conn->real_escape_string($list_id);
            $priority = $conn->real_escape_string($priority);
            $deadline = $conn->real_escape_string($deadline);
            //prevent entry of empty data
            if (empty($task_name) || empty($task_description) || empty($priority) || empty($deadline)) {
                $error[] = "Task name, description, priority and deadline are required fields.";
            } else {
                $sql = "INSERT INTO tbl_tasks (task_name, task_description, list_id, priority, deadline) VALUES ('$task_name', '$task_description', '$list_id', '$priority', '$deadline')";
                if ($conn->query($sql) === TRUE) {
                    $success[] = "New task added successfully";
                } else {
                    $error[] = "Error: " . $sql . "<br>" . $conn->error;
                }
            }
            $conn->close();
        }
    }
    ?>

    <!-- Add Tasks Algorithms Ends  Here-->
    <?php if (!empty($success)): ?>
        <div class="success">
            <?php foreach ($success as $msg): ?>
                <p><?php echo $msg; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="error">
            <?php foreach ($error as $msg): ?>
                <p><?php echo $msg; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- <h3>Update Selected Task</h3> -->
    <!-- Update Task Algorithms Starts here -->
    <?php
    // Check if the form is submitted for updating a task
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_task'])) {
        // Process the form data for updating a task
        if (isset($_POST['update_task'])) {
            $task_id = $_POST['task_id'];
            $task_name = $_POST['task_name'];
            $description = $_POST['task_description'];
            $list_id = $_POST['list_id'];
            $priority = $_POST['priority'];
            $deadline = $_POST['deadline'];
            // Here you can add code to update the task in the database or perform other actions
            echo "<p>Task with ID '$task_id' has been updated successfully!</p>";
            //connect to database and update the task
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "task_manager";
            $conn = new mysqli($servername, $username, $password, $dbname);
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            //secure the input data to prevent SQL injection
            $task_id = $conn->real_escape_string($task_id);
            $task_name = $conn->real_escape_string($task_name);
            $description = $conn->real_escape_string($description);
            $list_id = $conn->real_escape_string($list_id);
            $priority = $conn->real_escape_string($priority);
            $deadline = $conn->real_escape_string($deadline);

            $sql = "UPDATE tbl_tasks SET task_name='$task_name', task_description='$description', list_id='$list_id', priority='$priority', deadline='$deadline' WHERE task_id='$task_id'";
            if ($conn->query($sql) === TRUE) {
                $success[] = "Task updated successfully";
            } else {
                $error[] = "Error: " . $sql . "<br>" . $conn->error;
            }
            $conn->close();
        }
    }

    ?>
    <!-- Update Task Algorithms Ends here -->

    <h3>View Tasks Algorithms Starts Here</h3>
    <?php echo "Perform Update View Records"; ?>
    <table>
        <tr>
            <th>Task ID</th>
            <th>Tasks Name</th>
            <th>Task Description</th>
            <th>Priority</th>
            <th>Deadline</th>
            <th>Actions</th>
        </tr>
        <?php
        // Here you can add code to retrieve tasks from a database and display them 
        //connect to database and retrieve tasks
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "task_manager";
        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $sql = "SELECT * FROM tbl_tasks";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["task_id"] . "</td>";
                echo "<td>" . $row["task_name"] . "</td>";
                echo "<td>" . $row["task_description"] . "</td>";
                echo "<td>" . $row["priority"] . "</td>";
                echo "<td>" . $row["deadline"] . "</td>";
                echo "<td>";
                echo "<a href='" . $_SERVER['PHP_SELF'] . "?id=" . $row["task_id"] . "'>Update</a> ";
                echo "<a href='" . $_SERVER['PHP_SELF'] . "?id=" . $row["task_id"] . "'>Delete</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No tasks found.</td></tr>";
        }
        $conn->close();
        ?>
        <tr>
            <td>1</td>
            <td>dummy data-Complete OOP Assignment</td>
            <td>High</td>
            <td>2024-06-30</td>
            <td>
                <a href='<?php echo $_SERVER['PHP_SELF']; ?>?id=1'>Update</a>
                <a href='<?php echo $_SERVER['PHP_SELF']; ?>?id=1'>Delete</a>
            </td>
        </tr>
    </table>
    <!-- View Selected Task Algorithms Starts here -->
    <?php
    // Check if a task ID is provided in the URL for viewing a specific task
    if (isset($_GET['id'])) {
        $task_id = $_GET['id'];
        // Here you can add code to retrieve the specific task from the database using the task ID
        //connect to database and retrieve the specific task
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "task_manager";
        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $sql = "SELECT * FROM tbl_tasks WHERE task_id='$task_id'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            // Output data of the selected task
            while ($row = $result->fetch_assoc()) {
                $task_name =  $row["task_name"];
                $task_description = $row["task_description"];
                $priority = $row["priority"];
                $deadline = $row["deadline"];
                $list_id = $row["list_id"];
    ?>
                <h3>View Selected Task</h3>
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                    <input type="hidden" name="task_id" value="<?php echo $task_id; ?>">
                    <label for="task_name">Task Name:</label>
                    <input type="text" id="task_name" name="task_name" value="<?php echo $task_name; ?>">
                    <label for="description">Description:</label>
                    <textarea id="description" name="task_description"><?php echo $task_description; ?></textarea>
                    <label for="list_id">List ID:</label>
                    <input type="number" id="list_id" name="list_id" value="<?php echo $list_id; ?>">
                    <label for="priority">Priority:</label>
                    <select id="priority" name="priority">
                        <option value="Low" <?php echo ($priority == 'Low') ? 'selected' : ''; ?>>Low</option>
                        <option value="Medium" <?php echo ($priority == 'Medium') ? 'selected' : ''; ?>>Medium</option>
                        <option value="High" <?php echo ($priority == 'High') ? 'selected' : ''; ?>>High</option>
                    </select>
                    <label for="deadline">Deadline:</label>
                    <input type="date" id="deadline" name="deadline" value="<?php echo $deadline; ?>">
                    <input type="submit" name="update_task" value="Update Task">
                </form>
    <?php
            }
        } else {
            echo "<p>Task not found.</p>";
        }
        $conn->close();
    }
    ?>
    <!-- View Selected Task Algorithms Ends here -->
</div>
<!-- Tasks Ends Here -->

</html>