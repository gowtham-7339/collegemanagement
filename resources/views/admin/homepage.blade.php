<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f4f6f9;
}

.navbar{
    background:#1e3c72;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    color:white;
    font-size:24px;
    font-weight:bold;
}

.nav-links{
    list-style:none;
    display:flex;
    gap:20px;
}

.nav-links a{
    text-decoration:none;
    color:white;
    padding:10px 15px;
    border-radius:5px;
    transition:0.3s;
}

.nav-links a:hover{
    background:white;
    color:#1e3c72;
}

.container{
    padding:40px;
    text-align:center;
}

.container h1{
    color:#1e3c72;
    margin-bottom:10px;
}

.cards{
    margin-top:40px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.card h3{
    color:#1e3c72;
    margin-bottom:10px;
}
</style>
</head>
<body>

<nav class="navbar">
    <div class="logo">Admin Panel</div>

    <ul class="nav-links">
        <li><a href="/enqshow">Enquiry Data</a></li>
        <li><a href="/admin">Employee Add</a></li>
        <li><a href="/employeeshow">Employee Details</a></li>
        <li><a href="#">Staff Issues</a></li>
    </ul>
</nav>

<div class="container">
    <h1>Welcome Admin</h1>
    <p>College Management Dashboard</p>

    <div class="cards">

        <div class="card">
            <h3>Enquiry Data</h3>
            <p>View student enquiry records.</p>
        </div>

        <div class="card">
            <h3>Employee Add</h3>
            <p>Add new employees and staff.</p>
        </div>

        <div class="card">
            <h3>Employee Details</h3>
            <p>Manage employee information.</p>
        </div>

        <div class="card">
            <h3>Staff Issues</h3>
            <p>Track and resolve staff issues.</p>
        </div>

    </div>
</div>

</body>
</html>