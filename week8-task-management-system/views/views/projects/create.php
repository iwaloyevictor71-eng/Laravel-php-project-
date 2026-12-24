
<!DOCTYPE html>
<html>
<head>
    <title>Create New Project</title>
</head>
<body>

    <h1>Create New Project</h1>

    <form action="/projects/create" method="POST">

        <label>Project Name:</label>
        <input type="text" name="name" required>

        <br><br>

        <label>Description:</label>
        <textarea name="description"></textarea>

        <br><br>

        <button type="submit">Create Project</button>

    </form>

</body>
</html>

