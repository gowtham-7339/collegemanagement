<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        .bg-video{
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            object-fit:cover;
            z-index:-1;
        }

        h1{
            color: white;
            margin:40px;

        }
        .navs{
            display:flex;
            justify-content:center;
        }

        /* nav{
            display:flex;
            flex-direction:row;
            gap:20px;
        } */
        
    </style>
</head>
<body>
    <div class="navs">
        <!-- <nav>
            <h1><a href="">home</a></h1>
            <h1>about</h1>
            <h1><a href="admin.html">admin</a></h1>
        </nav> -->
    </div>
    <marquee behavior="" direction="right"><h1>GOUTHAM SIR HIIIII :</h1></marquee>
     <video class="bg-video" autoplay muted loop>
        <source src="{{assets('video/abc.mp4')}}" type="video/mp4">
    </video>
   
</body>
</html>