<?php
include 'config.php'; 

$message = '';

if(isset($_POST['action']) && $_POST['action'] == 'add_task'){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $assigned_to = mysqli_real_escape_string($conn, $_POST['assigned_to']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $due_date = mysqli_real_escape_string($conn, $_POST['due_date']);

    $query = "INSERT INTO tasks (title, description, assigned_to, status, priority, due_date, created_at)
              VALUES ('$title', '$description', '$assigned_to', '$status', '$priority', '$due_date', NOW())";

    if(mysqli_query($conn, $query)){
        echo json_encode(['status'=>'success','message'=>'Task added successfully!']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Database error: ' . mysqli_error($conn)]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Add Task - Task Manager</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md">
    <h1 class="text-2xl font-bold mb-4 text-center">Create New Task</h1>

    <div id="message" class="text-center mb-4"></div>

    <form id="taskForm" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Task Title *</label>
            <input type="text" name="title" placeholder="Enter Task Title" required
                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:border-blue-500" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" placeholder="Enter task description"
                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:border-blue-500"></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Assign To *</label>
            <input type="text" name="assigned_to" placeholder="Enter assignee name" required
                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:border-blue-500" />
        </div>

        <div class="flex gap-2">
            <div class="w-1/2">
                <label class="block text-sm font-medium text-gray-700">Priority</label>
                <select name="priority"
                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:border-blue-500">
                    <option value="Low">Low</option>
                    <option value="Medium">Medium</option>
                    <option value="High">High</option>
                </select>
            </div>
            <div class="w-1/2">
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status"
                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:border-blue-500">
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Due Date *</label>
            <input type="date" name="due_date" required
                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:border-blue-500" />
        </div>

        <div class="flex gap-3">
            <a href="dashboard.php" class="w-1/2 text-center bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded-lg">Cancel</a>
            <button type="submit" class="w-1/2 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">Create Task</button>
        </div>
    </form>
</div>

<script>
document.getElementById('taskForm').addEventListener('submit', function(e){
    e.preventDefault();

    const formData = new FormData(this);
    formData.append('action','add_task');

    fetch('add_task.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        const msgDiv = document.getElementById('message');
        if(data.status === 'success'){
            msgDiv.className = "text-center mb-4 text-green-600 font-medium";
            this.reset();
        } else {
            msgDiv.className = "text-center mb-4 text-red-600 font-medium";
        }
        msgDiv.textContent = data.message;
    })
    .catch(err => console.error(err));
});
</script>

</body>
</html>

