
<!DOCTYPE html>
<html>
<head>
    <title>Create New Task</title>
</head>
<body>

    <h1>Create New Task</h1>

    <form action="/tasks/create" method="POST">

        <label>Task Title:</label>
        <input type="text" name="title" required>

        <br><br>

        <label>Description:</label>
        <textarea name="description"></textarea>

        <br><br>

        <label>Project ID:</label>
        <input type="number" name="project_id" required>

        <br><br>

        <label>Category ID:</label>
        <input type="number" name="category_id">

        <br><br>

        <button type="submit">Create Task</button>

    </form>

</body>
</html>

