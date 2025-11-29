<!DOCTYPE html>
<html>
<script src="https://kit.fontawesome.com/bb7be218d0.js" crossorigin="anonymous"></script>
    <head>
        <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>SE</title>
    </head>
   
    <body>
        <div class="body">
        <nav id="sidebar">
           
        <a href="home.php" class="h"><i class="fa-solid fa-house"></i>Home</a>
            <a href="program.php"><i class="fa-solid fa-book"></i>Program</a>
            <a href="about.php"><i class="fa-solid fa-address-card"></i>About</a>
            <a href="vacancy.php"><i class="fa-solid fa-newspaper"></i>Vacancy </a>
            <a href="contact.php"><i class="fa-solid fa-address-book"></i>Contact</a>
            <a href="event.php"><i class="fa-solid fa-address-book"></i>Notice</a>
            <a href="gallary.php"><i class="fa-regular fa-image"></i></i>Gallary</a>
            <a href="rating_review.php"><i class="fa-regular fa-star"></i>Rating</a>
            <a href="login.php"><i class="fa-solid fa-right-to-bracket"></i>Login</a>
            
           
        </nav>
        <div class="engi">
            <img src="image/shutterstock_207973071.jpg" >
        </div>
        <div class="ce1">
         <h2 style="color: black;">Bachelor of Software Engineering</h2>   
         <p>
            A Bachelor of Software Engineering is an undergraduate degree focused on the design, development, testing, and<br>
            maintenance of software systems. It typically includes coursework in programming, software development methodologies,<br>
            software project management, computer science fundamentals, mathematics, and sometimes hardware and systems <br>
            engineering  . This degree prepares students for various roles in the software industry, such as software developers, software<br>
            engineers, system analysts, and IT project managers. The program often includes practical experience through internships,<br>
             projects, and sometimes co-op programs to provide hands-on learning in real-world environments.
             <div style="margin-left: 0px;" class="pdf-section">
            <button class="but" onclick="openPDF()">Syllabus </button>
        </div>

         </p>
        </div>
        <div class="ce1" id="ce">
            <div class="d12" style="border: 1px solid; text-align: center;">
                <h3> <i class="fa-solid fa-calendar-days" id="date"></i>Start date</h3>
            <p style="margin-top: 0;">July 2018, February 2019</p>
        </div>
        <div class="d12" style="border: 1px solid; text-align: center;">
            <h3 ><i class="fa-regular fa-clock" id="time"></i>Duration</h3>
        <p style="margin-top: 0;">4 years</p>
    </div>
    <div class="d12" style="border: 1px solid; text-align: center;">
        <h3><i class="fa-solid fa-money-bill" id="price"></i>Price</h3>
        <p style="margin-top: 0;">5 lakhs</p>

    </div>
        </div>
        <div class="related">
            <h3 >Related Items</h3>
            <div class="img1">
                <a target="_blank">
                    <img src="image/pharm.jpg">
                    </a>
                    <p class="bba" id="b" onclick="go4()"><b> Pharmecy</b></p>
                    
            </div>

            <div class="img1">
                <a target="_blank">
                    <img src="image/law.jpg">
                    </a>
                    <p class="bba" id="b" onclick="go5()"><b> Arts and Law</b></p>
                   
        </div>   

        <div class="img1">
            <a target="_blank">
                <img src="image/CE.jpg">
                </a>
                <p class="bba" id="b" onclick="go1()"><b> Cicil Engineering</b></p>
               
    </div>   
         
        <div class="img1">
            <a target="_blank">
                <img src="image/Bba.jpg">
                </a>
                <p class="bba" id="b"onclick="go3()"><b> Business Adiministration</b></p>
                
    </div>
        </div>

      </div>
      <script>
      
      function openPDF() {
         
          window.open('image/se.pdf', '_blank');  
      }
    </script>
      <script src="script.js"></script>
    </body>
</html>