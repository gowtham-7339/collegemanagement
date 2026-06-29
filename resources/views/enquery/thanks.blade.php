<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanks For You</title>
    <style>
        #bg-video{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    object-fit:cover;
    z-index:-2;
}
    </style>
</head>
<body>
    <video autoplay muted loop id="bg-video">
    <source src="{{asset('video/thank.mp4')}}" type="video/mp4">
</video>

</body>
</html>