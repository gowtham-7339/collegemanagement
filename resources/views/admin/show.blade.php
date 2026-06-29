 <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employee Details</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#eef2f7;
    padding:30px;
}

.container{
    max-width:1200px;
    margin:auto;
}

h1{
    text-align:center;
    color:#2c3e50;
    margin-bottom:25px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
}

th{
    background:#3498db;
    color:white;
    padding:15px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f1f8ff;
}

.employee-img{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:8px;
    border:2px solid #3498db;
}

.delete-btn{
    background:#e74c3c;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:5px;
    display:inline-block;
}

.delete-btn:hover{
    background:#c0392b;
}
</style>

</head>
<body>

<div class="container">
    <h1>Employee Details</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Date Of Joining</th>
            <th>Address</th>
            <th>Image</th>
            <th>Action</th>
        </tr>

        @foreach($data as $row)
        <tr>
            <td>{{ $row->id }}</td>
            <td>{{ $row->name }}</td>
            <td>{{ $row->email }}</td>
            <td>{{ $row->phone }}</td>
            <td>{{ $row->date }}</td>
            <td>{{ $row->address }}</td>
            <td>
                <img src="{{ asset('images/'.$row->img) }}" alt="No Image" class="employee-img">
            </td>
            <td>
                <a href="/employeedelete/{{$row->id}}" class="delete-btn">Delete</a>
            </td>
        </tr>
        @endforeach

    </table>
</div>

</body>
</html>