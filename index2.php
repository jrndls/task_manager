<?php
include './controller/class.initializer.php';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task Manager Demo</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> -->
    <link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <!-- Navigation-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top" id="sideNav">
        <a class="navbar-brand js-scroll-trigger" href="#page-top">
            <span class="d-block d-lg-none">Site Name</span>
            <span class="d-none d-lg-block"><img class="img-fluid img-profile rounded-circle mx-auto mb-2" src="#" alt="..." /></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link js-scroll-trigger" href="#add_task">Add Tasks</a></li>
                <li class="nav-item"><a class="nav-link js-scroll-trigger" href="#view_tasks">View Tasks</a></li>
            </ul>
        </div>
    </nav>
    <br><br><br><br>
    <h1>Task Manager Object Oriented Programming</h1>
    <?php
    // print_r($_POST);
    //check Class Database connection
    // $result = $db->testing();
    // if ($result) {
    //     $success[] = "Successfully connected to the database.";
    // } else {
    //     echo "Failed to connect to the database.";
    //     $error[] = "Failed to connect to the database.";
    // }

    // if (isset($success)) {
    //     foreach ($success as $s) {
    //         echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
    //                 <strong>Success ahaha!</strong> ' . $s . '
    //                 <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    //             </div>';
    //     }
    // }
    // if (isset($error)) {
    //     foreach ($error as $e) {
    //         echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
    //                 <strong>Error huhuh!</strong> ' . $e . '
    //                 <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    //             </div>';
    //     }
    // }
    ?>
    <h2>Add Tasks</h2>
    <!-- Add Tasks Modal -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
        Add Task
    </button>
    <?php
    //Add Tasks Algorithms Starts Here
    if (isset($_POST['add_task'])) {
        $task_name = $_POST['task_name'];
        $task_description = $_POST['task_description'];
        $priority = $_POST['priority'];
        $deadline = $_POST['deadline'];
        if (empty($task_name) || empty($task_description) || empty($priority) || empty($deadline)) {
            $error[] = "All fields are required.";
        } else {
            $result = $task->save_task($task_name, $task_description, $priority, $deadline);
            if ($result) {
                $success[] = "Task added successfully.";
            } else {
                $error[] = "Failed to add task.";
            }
        }
    }

    //Update Tasks Algorithms Starts Here
    if (isset($_POST['update_task'])) {
        $task_id = $_POST['task_id'];
        $task_name = $_POST['task_name'];
        $task_description = $_POST['task_description'];
        $priority = $_POST['priority'];
        $deadline = $_POST['deadline'];
        if (empty($task_id) || empty($task_name) || empty($task_description) || empty($priority) || empty($deadline)) {
            $error[] = "All fields are required.";
        } else {
            $result = $task->update_task($task_id, $task_name, $task_description, $priority, $deadline);
            if ($result) {
                $success[] = "Task updated successfully.";
            } else {
                $error[] = "Failed to update task.";
            }
        }
    }

    //Database Operations Feedback
    if (isset($success)) {
        foreach ($success as $s) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> ' . $s . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
        }
    }
    if (isset($error)) {
        foreach ($error as $e) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> ' . $e . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
        }
    }
    // $check_task = $task->testing();
    // if ($check_task) {
    //     echo "Successfully connected Task Class.";
    // } else {
    //     echo "Failed to connect to Task Class.";
    // }
    //$tasks = $task->getAllTasks();

    //View Selected Tasks Algorithms Starts Here    
    if (isset($_GET['id'])) {
        $task_id = $_GET['id'];
        //echo "Ano na ini" . $task_id;
        $task_details = $task->display_task($task_id);
        if ($task_details) {
            $row = $task_details;
            //print_r($row);
    ?>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                <input type="hidden" name="task_id" value="<?php echo $row['task_id']; ?>">
                <label for="task_name" class="form-control">Task Name:</label>
                <input type="text" id="task_name" name="task_name" class="form-control" value="<?php echo $row['task_name']; ?>" required><br>
                <label for="task_description" class="form-control">Task Description:</label>
                <input type="text" id="task_description" name="task_description" class="form-control" value="<?php echo $row['task_description']; ?>" placeholder="Task Description"><br>
                <input type="text" id="list_id" name="list_id" value="1"><br>
                <label for="priority" class="form-control">Priority:</label>
                <select id="priority" name="priority" class="form-control" required>
                    <option value="High" <?php echo ($row['priority'] == 'High') ? 'selected' : ''; ?>>High</option>
                    <option value="Medium" <?php echo ($row['priority'] == 'Medium') ? 'selected' : ''; ?>>Medium</option>
                    <option value="Low" <?php echo ($row['priority'] == 'Low') ? 'selected' : ''; ?>>Low</option>
                </select><br><br>
                <label for="deadline" class="form-control">Deadline:</label>
                <input type="date" id="deadline" name="deadline" class="form-control" value="<?php echo $row['deadline']; ?>" required><br><br>
                <input type="submit" name="update_task" value="Update Task" class="btn btn-primary">
            </form>
    <?php
        } else {
            $error = "Task not found.";
        }
    } else {
        $error = "No task ID provided.";
    }

    //Get All Tasks
    $tasks = $task->getAllTasks2();
    if (empty($tasks)) {
        $error[] = "No tasks found.";
    } else {
        $success[] = "Tasks retrieved successfully.";
    }
    ?>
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
        if (!empty($tasks)) {
            foreach ($tasks as $row) {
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
        ?>
    </table>
    <h1>Table with Pagination Algorithms Starts Here</h1>
    <div class="table-responsive">
        <table class="table table-bordered">
            <tr>
                <th>Task ID</th>
                <th>Tasks Name</th>
                <th>Task Description</th>
                <th>Priority</th>
                <th>Deadline</th>
                <th>Actions</th>
            </tr>
            <?php
            $tasks_per_page = 5;
            $total_tasks = count($tasks);
            $total_pages = ceil($total_tasks / $tasks_per_page);
            $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

            // Safety check to ensure current page stays within valid bounds
            if ($current_page < 1) {
                $current_page = 1;
            }
            if ($current_page > $total_pages && $total_pages > 0) {
                $current_page = $total_pages;
            }

            $start_index = ($current_page - 1) * $tasks_per_page;
            $paginated_tasks = array_slice($tasks, $start_index, $tasks_per_page);

            if (!empty($paginated_tasks)) {
                foreach ($paginated_tasks as $row) {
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
                // Changed colspan to 6 to match your 6 table headers
                echo "<tr><td colspan='6'>No tasks found.</td></tr>";
            }
            ?>
        </table>
        <div class="pagination" style="display: flex; justify-content: center; width: 100%; margin: 20px 0;">
            <ul class="pagination justify-content-center" style="margin:20px 0;">
                <?php
                // 1. PREVIOUS BUTTON
                // Only make it clickable if we are past page 1
                if ($current_page > 1) {
                    $prev_page = $current_page - 1;
                    echo "<li class='page-item'><a class='page-link' href='" . $_SERVER['PHP_SELF'] . "?page=$prev_page'>Previous</a></li>";
                } else {
                    echo "<li class='page-item disabled'><span class='page-link'>Previous</span></li>";
                }
                // 2. NUMBERED PAGES LOOP
                // This loop now only handles the actual page numbers
                for ($i = 1; $i <= $total_pages; $i++) {
                    // Highlight the current active page
                    $active_class = ($i == $current_page) ? 'active' : '';
                    echo "<li class='page-item $active_class'><a class='page-link' href='" . $_SERVER['PHP_SELF'] . "?page=$i'>$i</a></li>";
                }
                // 3. NEXT BUTTON
                // Only make it clickable if we haven't reached the last page
                if ($current_page < $total_pages) {
                    $next_page = $current_page + 1;
                    echo "<li class='page-item'><a class='page-link' href='" . $_SERVER['PHP_SELF'] . "?page=$next_page'>Next</a></li>";
                } else {
                    echo "<li class='page-item disabled'><span class='page-link'>Next</span></li>";
                }
                ?>
            </ul>
        </div>
    </div>
    <table class="table table-bordered">
        <tr>
            <th>Task ID</th>
            <th>Tasks Name</th>
            <th>Task Description</th>
            <th>Priority</th>
            <th>Deadline</th>
            <th>Actions</th>
        </tr>
        <?php
        // Filter tasks based on priority if filter is set
        $filtered_tasks = $tasks;
        if (isset($_GET['priority']) && in_array($_GET['priority'], ['High', 'Medium', 'Low'])) {
            $filter_priority = $_GET['priority'];
            $filtered_tasks = array_filter($tasks, function ($task) use ($filter_priority) {
                return $task['priority'] === $filter_priority;
            });
        }

        // Pagination logic remains the same but now uses $filtered_tasks
        $total_filtered_tasks = count($filtered_tasks);
        $total_pages = ceil($total_filtered_tasks / $tasks_per_page);
        $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

        // Safety check to ensure current page stays within valid bounds
        if ($current_page < 1) {
            $current_page = 1;
        }
        if ($current_page > $total_pages && $total_pages > 0) {
            $current_page = $total_pages;
        }

        $start_index = ($current_page - 1) * $tasks_per_page;
        $paginated_tasks = array_slice($filtered_tasks, $start_index, $tasks_per_page);

        if (!empty($paginated_tasks)) {
            foreach ($paginated_tasks as $row) {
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
            echo "<tr><td colspan='6'>No tasks found.</td></tr>";
        }
        ?>
    </table>
    <!-- The Modal -->
    <div class="modal" id="myModal">
        <!-- Add Tasks Algorithms Starts Here-->
        <!-- transfer to modal dialog -->
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Add Task</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <!-- Modal body -->
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                    <div class="modal-body">
                        <div class="mb-3 mt-3">
                            <label for="task_name" class="form-label">Task Name:</label>
                            <input type="text" class="form-control" id="task_name" name="task_name" required><br><br>
                            <label for="task_description" class="form-label">Task Description:</label>
                            <input type="text" class="form-control" id="task_description" name="task_description" placeholder="Task Description"><br><br>
                            <label for="list_id" class="form-label">List ID:</label>
                            <input type="text" class="form-control" id="list_id" name="list_id" value="1"><br>
                            <label for="priority" class="form-label">Priority:</label>
                            <select class="form-control" id="priority" name="priority" required>
                                <option value="High">High</option>
                                <option value="Medium">Medium</option>
                                <option value="Low">Low</option>
                            </select><br><br>
                            <label for="deadline" class="form-label">Deadline:</label>
                            <input type="date" class="form-control" id="deadline" name="deadline" required><br><br>
                        </div>
                    </div>
                    <!-- Modal footer -->
                    <div class="modal-footer">
                        <input type="submit" name="add_task" value="Add Task" class="btn btn-primary" data-bs-dismiss="modal">
                    </div>
                </form>
            </div>
        </div>
        </form>
    </div>
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script> -->
    <script src="assets/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>