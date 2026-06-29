 <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Enquiry Details</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:linear-gradient(135deg,#1e3c72,#2a5298);
    min-height:100vh;
    padding:30px;
}

.container{
    width:95%;
    margin:auto;
    background:#fff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h1{
    text-align:center;
    color:#1e3c72;
    margin-bottom:25px;
}

table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:10px;
}

th{
    background:#1e3c72;
    color:white;
    padding:15px;
    text-align:center;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:nth-child(even){
    background:#f8f9fa;
}

tr:hover{
    background:#eaf2ff;
    transition:0.3s;
}

.delete-btn{
    background:#dc3545;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:5px;
    font-weight:bold;
}

.delete-btn:hover{
    background:#b02a37;
}

.follow-btn{
    background:#198754;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:5px;
    font-weight:bold;
}

.follow-btn:hover{
    background:#146c43;
}

@media(max-width:768px){
    .container{
        overflow-x:auto;
    }

    table{
        min-width:900px;
    }
}
</style>
</head>
<body>

<div class="container">
    <h1>Student Enquiry Details</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Contact</th>
            <th>Address</th>
            <th>Course</th>
            <th>University</th>
            <th>Follow</th>
        </tr>

        @foreach($enqdata as $row)
        <tr>
            <td>{{ $row->id }}</td>
            <td>{{ $row->name }}</td>
            <td>{{ $row->phone }}</td>
            <td>{{ $row->address }}</td>
            <td>{{ $row->course }}</td>
            <td>{{ $row->university }}</td>

            <td>
                <a href="/follows" class="follow-btn">
                    Follow
                </a>
            </td>
        </tr>
        @endforeach

    </table>
</div>

</body>
</html>