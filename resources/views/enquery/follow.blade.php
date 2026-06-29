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
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,.2);
}

h2{
    text-align:center;
    margin-bottom:25px;
    color:#2a5298;
}

.form-group{
    margin-bottom:15px;
}

label{
    display:block;
    margin-bottom:6px;
    font-weight:600;
    color:#333;
}

input,
select,
textarea{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
}

input:focus,
select:focus,
textarea:focus{
    outline:none;
    border-color:#2a5298;
}

textarea{
    resize:none;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:8px;
    background:#2a5298;
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#1e3c72;
}

.result{
    margin-top:20px;
    padding:15px;
    border-radius:10px;
    background:#f5f5f5;
    display:none;
}

.result h3{
    color:green;
    margin-bottom:10px;
}
</style>
</head>
<body>

<div class="container">

    <h2>📚 Student Enquiry Form</h2>

    <form id="enquiryForm">
        
        <div class="form-group">
            <label>Handled By Staff</label>
            <select id="staff" required>
                <option value="">Select Staff</option>
                <option>Ravi Kumar</option>
                <option>Suresh Babu</option>
                <option>Priya Devi</option>
                <option>Arun Kumar</option>
            </select>
        </div>

        <div class="form-group">
            <label>Follow-Up Date</label>
            <input type="date" id="followup" required>
        </div>

        <div class="form-group">
            <label>Enquiry Status</label>
            <select id="status" required>
                <option value="">Select Status</option>
                <option>Interested</option>
                <option>Hot Lead</option>
                <option>Ringing No Response</option>
                <option>Number Busy</option>
                <option>Joined</option>
                <option>Lost</option>
            </select>
        </div>

        <div class="form-group">
            <label>Remarks</label>
            <textarea id="remarks" rows="4"></textarea>
        </div>

        <button type="submit">Submit Enquiry</button>

    </form>

    <div class="result" id="result">
        <h3>✅ Enquiry Submitted Successfully</h3>
        <p id="output"></p>
    </div>

</div>

<script>
document.getElementById("enquiryForm").addEventListener("submit", function(e){

    e.preventDefault();

    let student = document.getElementById("student").value;
    let mobile = document.getElementById("mobile").value;
    let course = document.getElementById("course").value;
    let staff = document.getElementById("staff").value;
    let followup = document.getElementById("followup").value;
    let status = document.getElementById("status").value;
    let remarks = document.getElementById("remarks").value;

    document.getElementById("result").style.display="block";

    document.getElementById("output").innerHTML=
    `
    <b>Name:</b> ${student}<br>
    <b>Mobile:</b> ${mobile}<br>
    <b>Course:</b> ${course}<br>
    <b>Staff:</b> ${staff}<br>
    <b>Follow-Up Date:</b> ${followup}<br>
    <b>Status:</b> ${status}<br>
    <b>Remarks:</b> ${remarks}
    `;

    this.reset();
});
</script>

</body>
</html>