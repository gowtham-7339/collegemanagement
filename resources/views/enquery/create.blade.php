<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>College Enquiry Form</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#1e3c72,#2a5298);
    padding:20px;
}

.container{
    width:100%;
    max-width:550px;
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    color:#1e3c72;
    margin-bottom:25px;
}

.form-group{
    margin-bottom:15px;
}

label{
    display:block;
    font-weight:600;
    margin-bottom:6px;
    color:#333;
}

input,
textarea,
select{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
    font-size:15px;
    transition:0.3s;
}

input:focus,
textarea:focus,
select:focus{
    border-color:#1e3c72;
    box-shadow:0 0 8px rgba(30,60,114,0.3);
}

textarea{
    resize:none;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#1e3c72;
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#2a5298;
}
</style>
</head>
<body>

<div class="container">
    <h2>College Enquiry Form</h2>

    <form action="/enquirystore" method="post">
     @csrf
        <div class="form-group">
            <label>Student Name</label>
            <input type="text" placeholder="Enter Student Name" name="name">
        </div>

        <div class="form-group">
            <label>Contact Number</label>
            <input type="tel" placeholder="Enter Contact Number" name="phone">
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea rows="4" placeholder="Enter Full Address" name="address"></textarea>
        </div>

        <div class="form-group">
            <label>Select University</label>
            <select name="university">
                <option>-- Select University --</option>
                <option>Bharathidasan University</option>
                <option>Alagappa University</option>
                <option>Bharathiar University</option>
            </select>
        </div>

        <div class="form-group">
            <label >Select Course</label>
            <select  name="course">
                <option>-- Select Course --</option>
                <option>BCA</option>
                <option>B.Sc Computer Science</option>
                <option>B.Com</option>
                <option>BBA</option>
                <option>MCA</option>
                <option>MBA</option>
            </select>
        </div>

        <button type="submit">Submit Enquiry</button>

    </form>
</div>

</body>
</html>