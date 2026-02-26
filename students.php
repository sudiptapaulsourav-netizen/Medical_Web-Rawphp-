<?php
// Fetch the API data
$api_url = 'http://127.0.0.1:8000/api/studentsshow';
$data = json_decode(file_get_contents($api_url), true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students List</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <h1>Students List</h1>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date of Birth</th>
                <th>Gender</th>
                <th>Address</th>
                <th>Created At</th>
                <th>Updated At</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($data as $student) {
                echo '<tr>';
                echo '<td>' . $student['id'] . '</td>';
                echo '<td>' . $student['name'] . '</td>';
                echo '<td>' . $student['email'] . '</td>';
                echo '<td>' . $student['phone'] . '</td>';
                echo '<td>' . $student['date_of_birth'] . '</td>';
                echo '<td>' . $student['gender'] . '</td>';
                echo '<td>' . $student['address'] . '</td>';
                echo '<td>' . $student['created_at'] . '</td>';
                echo '<td>' . $student['updated_at'] . '</td>';
                echo '</tr>';
            }
            ?>
        </tbody>
    </table>

</body>
</html>
