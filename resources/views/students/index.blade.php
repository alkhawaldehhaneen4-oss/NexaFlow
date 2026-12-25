<!DOCTYPE html>
<html>
<head>
    <title>Students List</title>
</head>
<body>

<h2>Students</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>College</th>
        <th>Major</th>
    </tr>

    @foreach ($students as $student)
    <tr>
        <td>{{ $student->student_id }}</td>
        <td>{{ $student->full_name }}</td>
        <td>{{ $student->email }}</td>
        <td>{{ $student->college }}</td>
        <td>{{ $student->major }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>
