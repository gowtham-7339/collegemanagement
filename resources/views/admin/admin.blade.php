 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Details</title>

    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body{
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        form{
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            width: 350px;
        }

        h2{
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label{
            display: block;
            margin-top: 10px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="tell"],
        input[type="file"]{
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"]{
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover{
            background: #0056b3;
        }
    </style>
</head>
<body>

    <form action="/employeestore" method="post" enctype="multipart/form-data">
        @csrf 
        <h2>Employee Details</h2>

        <label>Name</label>
        <input type="text" placeholder="Enter employee name" name="name">

        <label>Email</label>
        <input type="email" placeholder="Enter employee email" name="email">

        <label>Phone</label>
        <input type="tell" placeholder="Enter employee phone" name="phone">

        <label>Address</label>
        <input type="text" placeholder="Enter employee address" name="address">

         <label>Joining Date</label>
        <input type="date" placeholder="Enter employee address" name="date">

        <label>Image</label>
        <input type="file" name="img">

        <input type="submit" value="Submit">
    </form>

</body>
</html>