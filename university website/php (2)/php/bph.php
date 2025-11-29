<!DOCTYPE html>
<html>
<script src="https://kit.fontawesome.com/bb7be218d0.js" crossorigin="anonymous"></script>
    <head>
        <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>BPH</title>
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
            <img src="image/pharm.jpg" >
        </div>
        <div class="ce1">
         <h2 style="color: black;">Bachelor Of Pharmacy</h2>   
         <p>
            A Bachelor of Pharmacy (B.Pharm) is an undergraduate degree focusing on pharmaceutical sciences, including<br>
            pharmacology, pharmaceutics, pharmaceutical chemistry, and pharmacy practice. The program combines theoretical<br>
             coursework with practical lab work and internships in various healthcare settings. Graduates are prepared for<br>
              roles such as pharmacists, clinical researchers, and pharmaceutical sales representatives, and they may<br> 
              pursue advanced studies in pharmacy or related fields.
              <div style="margin-left: 0px;" class="pdf-section" >
            <button class="but" onclick="openPDF()">Syllabus </button>
        </div>
         </p>
        </div>
        

        <div class="ce1" id="ce" style="margin-left:225px;">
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
                <a target="_blank" href="image/shutterstock_207973071.jpg">
                    <img src="image/shutterstock_207973071.jpg">
                    </a>
                    <p class="bba" id="b" onclick="go6()"><b> Software Engineering</b></p>
                    
            </div>

            <div class="img1">
                <a target="_blank" href="image/law.jpg">
                    <img src="image/law.jpg">
                    </a>
                    <p class="bba" id="b" onclick="go5()"><b> Arts and Law</b></p>
                   
        </div>   

        <div class="img1">
            <a target="_blank" href="image/BIT.webp">
                <img src="image/BIT.webp">
                </a>
                
                <p class="bit" id="b" onclick="go2()"><b> Information Technology</b></p>
                
        </div>
         
        <div class="img1">
            <a target="_blank" href="image/Bba.jpg">
                <img src="image/Bba.jpg">
                </a>
                <p class="bba" id="b"onclick="go3()"><b> Business Adiministration</b></p>
                
    </div>
        </div>

      </div>
      <script>
      
        function openPDF() {
           
            window.open('image/Bachelor of Public Health.pdf', '_blank');  
        }
      </script>
      <script src="script.js"></script>
      
    </body>
</html>