<?php
// Read JSON file
$json_data = file_get_contents('subject.json');
$courses = json_decode($json_data, true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course List</title>
</head>
<body>

<h2> Course List</h2>
<table>
    <thead>
        <tr>
            <th>Course Code</th>
            <th>Course No.</th>
            <th>Descriptive Title</th>
            <th>Lec</th>
            <th>Lab</th>
            <th>Units</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($courses as $course): ?>
        <tr>
            <td><?= $course['course_code'] ?></td>
            <td><?= $course['course_no'] ?></td>
            <td><?= $course['descriptive_title'] ?></td>
            <td><?= $course['lec'] ?></td>
            <td><?= $course['lab'] ?></td>
            <td><?= $course['lec'] + $course['lab'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
