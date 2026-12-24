
<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
</head>
<body>

    <h1>Edit Task</h1>

    <form action="/tasks/update" method="POST">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars((string) $task['id']) ?>">

        <label>Task Title:</label>
        <input type="text" name="title"
               value="<?= htmlspecialchars($task['title']) ?>" required>

        <br><br>

        <label>Description:</label>
        <textarea name="description"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>

        <br><br>

        <label>Status:</label>
        <select name="status">
            <option value="Pending">Pending</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
        </select>

        <br><br>

        <button type="submit">Update Task</button>

    </form>

</body>
</html>

