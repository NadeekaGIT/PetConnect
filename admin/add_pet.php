<form action="save_pet.php" method="POST" enctype="multipart/form-data">
    <label>Name:</label>
    <input type="text" name="name" required><br>

    <label>Type:</label>
    <select name="type" required>
        <option value="dog">Dog</option>
        <option value="cat">Cat</option>
        <option value="bird">Bird</option>
        <option value="other">Other</option>
    </select><br>

    <label>Age:</label>
    <input type="text" name="age" required><br>

    <label>Gender:</label>
    <select name="gender" required>
        <option value="male">Male</option>
        <option value="female">Female</option>
    </select><br>

    <label>Health Status:</label>
    <input type="text" name="health_status"><br>

    <label>Image:</label>
    <input type="file" name="image" required><br>

    <input type="submit" value="Add Pet">
</form>
