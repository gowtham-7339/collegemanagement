 <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IITT College</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    color:white;
    line-height:1.8;
}

/* Background Video */
#bg-video{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    object-fit:cover;
    z-index:-2;
}

/* Overlay */
.overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.65);
    z-index:-1;
}

/* Navigation */
nav{
    position:fixed;
    top:0;
    width:100%;
    display:flex;
    justify-content:flex-end;
    gap:15px;
    padding:15px 40px;
    background:rgba(0,0,0,0.4);
    backdrop-filter:blur(5px);
    z-index:100;
}

nav a{
    text-decoration:none;
    color:white;
    background:#00b894;
    padding:10px 20px;
    border-radius:25px;
    transition:0.3s;
    font-weight:bold;
}

nav a:hover{
    background:#019875;
    transform:scale(1.05);
}

/* Hero Section */
.hero{
    height:100vh;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:20px;
}

.hero h1{
    font-size:60px;
    color:#ffd700;
    text-shadow:2px 2px 10px black;
}

.hero p{
    font-size:22px;
    margin-top:15px;
    max-width:800px;
}

/* Content Section */
.section{
    width:85%;
    margin:40px auto;
    padding:25px;
    background:rgba(255,255,255,0.12);
    border-radius:15px;
    backdrop-filter:blur(8px);
    box-shadow:0 0 15px rgba(0,0,0,0.4);
}

.section h2{
    color:#00ffff;
    margin-bottom:15px;
    text-align:center;
}

.section p{
    text-align:justify;
    font-size:18px;
}

ul{
    margin-left:30px;
    font-size:18px;
}

li{
    margin-bottom:8px;
}

/* Footer */
footer{
    text-align:center;
    padding:20px;
    background:rgba(0,0,0,0.5);
    margin-top:30px;
}

/* Mobile */
@media(max-width:768px){

    nav{
        justify-content:center;
        flex-wrap:wrap;
    }

    .hero h1{
        font-size:35px;
    }

    .hero p{
        font-size:18px;
    }

    .section{
        width:95%;
    }
}
</style>
</head>
<body>

<!-- Background Video -->
<video autoplay muted loop id="bg-video">
    <source src="{{asset('video/college.mp4')}}" type="video/mp4">
</video>

<div class="overlay"></div>

<!-- Navigation -->
<nav>
    <a href="/index">Home</a>
    <a href="/enquery">Enquiry</a>
    <a href="/password">Admin</a>
    <a href="#about">About</a>
</nav>

<!-- Hero -->
<section class="hero">
    <h1>IITT COLLEGE</h1>
    <p>
        Indian Institute of Textile Training (IITT), Tiruppur
        Providing Quality Education, Distance Learning,
        Skill Development and Professional Training Since 2003.
    </p>
</section>

<!-- About -->
<section class="section" id="about">
    <h2>About IITT College</h2>
    <p>
        Indian Institute of Textile Training (IITT), established in 2003,
        is a leading educational institution in Tiruppur committed to
        providing quality higher education, skill development, distance
        education and professional training programs.
    </p>
    <br>
    <p>
        Located in Tiruppur, the knitwear capital of India, IITT College
        bridges the gap between academic learning and industrial
        requirements through practical training and industry exposure.
    </p>
</section>

<!-- Vision -->
<section class="section">
    <h2>Vision</h2>
    <p>
        To become a center of excellence in education, skill development,
        and industry-oriented training by empowering students with
        knowledge, technical skills and professional values.
    </p>
</section>

<!-- Mission -->
<section class="section">
    <h2>Mission</h2>
    <ul>
        <li>Provide quality education and training programs.</li>
        <li>Develop technical and professional competencies.</li>
        <li>Promote innovation, creativity and entrepreneurship.</li>
        <li>Enhance employability through industry-oriented curriculum.</li>
        <li>Contribute to social and economic development.</li>
    </ul>
</section>

<!-- Programs -->
<section class="section">
    <h2>Academic Programs</h2>
    <ul>
        <li>Fashion Designing</li>
        <li>Apparel Merchandising</li>
        <li>Textile Technology</li>
        <li>Computer Applications</li>
        <li>Skill Development Courses</li>
        <li>Professional Certification Programs</li>
        <li>Career-Oriented Diploma Courses</li>
    </ul>
</section>

<!-- Activities -->
<section class="section">
    <h2>Student Development Activities</h2>
    <ul>
        <li>Technical Workshops</li>
        <li>Industrial Visits</li>
        <li>Seminars and Conferences</li>
        <li>Skill Development Programs</li>
        <li>Personality Development Training</li>
        <li>Communication Skills Training</li>
        <li>Placement Training Sessions</li>
        <li>Entrepreneurship Development Programs</li>
    </ul>
</section>

<!-- Industry -->
<section class="section">
    <h2>Industry Connection</h2>
    <p>
        Being situated in Tiruppur, a globally recognized textile
        manufacturing hub, IITT maintains strong connections with textile
        industries, garment exporters, fashion houses and business
        organizations.
    </p>
</section>

<!-- Placement -->
<section class="section">
    <h2>Placement & Career Support</h2>
    <ul>
        <li>Resume Building Sessions</li>
        <li>Mock Interviews</li>
        <li>Soft Skills Training</li>
        <li>Aptitude Training</li>
        <li>Industry Internships</li>
        <li>Campus Recruitment Drives</li>
    </ul>
</section>

<!-- Achievements -->
<section class="section">
    <h2>Achievements</h2>
    <ul>
        <li>Successfully trained thousands of students.</li>
        <li>Contributed to skill development initiatives.</li>
        <li>Supported youth employment through vocational training.</li>
        <li>Maintained strong industry-academia relationships.</li>
        <li>Produced skilled professionals serving various industries.</li>
    </ul>
</section>

<footer>
    <h3>IITT College, Tiruppur</h3>
    <p>Education • Training • Skill Development • Career Growth</p>
</footer>

</body>
</html>