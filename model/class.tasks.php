<?php
class Tasks extends Database
{
    public function __construct()
    {
        parent::__construct();
    }
    public function testing()
    {
        $message = "Connected Task Class";
        return $message;
        // echo "Connected User Class";
    }
    public function getAllTasks()
    {
        $sql = "SELECT * FROM tbl_tasks";
        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        } else {
            return [];
        }
    }
    public function getAllTasks2()
    {
        $sql = mysqli_query($this->conn, "SELECT * FROM tbl_tasks");
        if (mysqli_num_rows($sql) > 0) {
            $row = mysqli_fetch_all($sql, MYSQLI_ASSOC);
            return $row;
        } else {
            return "No tasks found.";
        }
    }
    public function save_task($task_name, $task_description, $priority, $deadline)
    {
        $sql = "INSERT INTO tbl_tasks (task_name, task_description, priority, deadline) VALUES ('$task_name', '$task_description', '$priority', '$deadline')";
        if ($this->conn->query($sql) === TRUE) {
            return "New task created successfully.";
        } else {
            return "Error: " . $sql . "<br>" . $this->conn->error;
        }
    }
    public function display_task($task_id)
    {
        $sql = "SELECT * FROM tbl_tasks WHERE task_id='$task_id'";
        $result = $this->conn->query($sql);
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        } else {
            return null;
        }
    }
    public function update_task($task_id, $task_name, $task_description, $priority, $deadline)
    {
        $sql = "UPDATE tbl_tasks SET task_name='$task_name', task_description='$task_description', priority='$priority', deadline='$deadline' WHERE task_id='$task_id'";
        if ($this->conn->query($sql) === TRUE) {
            return "Task updated successfully.";
        } else {
            return "Error updating task: " . $this->conn->error;
        }
    }
}
