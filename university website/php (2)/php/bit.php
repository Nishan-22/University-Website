<!DOCTYPE html>
<html>
<script src="https://kit.fontawesome.com/bb7be218d0.js" crossorigin="anonymous"></script>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css">
        <title>BIT</title>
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
            <a href="gallary.php"><i class="fa-regular fa-image"></i>Gallary</a>
            <a href="rating_review.php"><i class="fa-regular fa-star"></i>Rating</a>
            <a href="login.php"><i class="fa-solid fa-right-to-bracket"></i>Login</a>
        </nav>
        
        <div class="engi">
            <img src="image/BIT.webp" alt="BIT Image">
        </div>

        <div class="ce1">
         <h2 style="color: black;">Bachelor of Information Technology</h2>   
         <p>
           Bachelor of Information Technology (BIT) program is one of the most demanding and popular degrees worldwide.<br> 
           The BIT program has been developed by the Gyanjyoit University  to provide an excellent IT education<br> 
           platform for students as well as to avail ample skilled graduates for professional business, industries, and <br>
           research. The BIT course is designed to hone the student’s ability with world-class knowledge in<br>
           advanced theoretical and practical aspects.<br>
         </p>
        </div>
       

        <div class="ce1" id="ce" style="margin-left: 247px;">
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
                <p style="margin-top: 0;">4 lakhs</p>
            </div>
        </div>
        <div class="pdf-section">
            <button class="but" onclick="openPDF()">Syllabus </button>
        </div>

        <div class="related">
            <h3 >Related Items</h3>
            <div class="img1">
                <a target="_blank">
                    <img src="image/shutterstock_207973071.jpg" alt="Software Engineering">
                </a>
                <p class="bba" id="b" onclick="go6()"><b> Software Engineering</b></p>
            </div>

            <div class="img1">
                <a target="_blank">
                    <img src="image/law.jpg" alt="Arts and Law">
                </a>
                <p class="bba" id="b" onclick="go5()"><b> Arts and Law</b></p>
            </div>   

            <div class="img1">
                <a target="_blank">
                    <img src="image/CE.jpg" alt="Civil Engineering">
                </a>
                <p class="bba" id="b" onclick="go1()"><b> Civil Engineering</b></p>
            </div>   

            <div class="img1">
                <a target="_blank">
                    <img src="image/Bba.jpg" alt="Business Administration">
                </a>
                <p class="bba" id="b" onclick="go3()"><b> Business Administration</b></p>
            </div>
        </div>

      </div>
      
      <script>
      
        function openPDF() {
           
            window.open('image/bit.pdf', '_blank');  
        }
      </script>
      <script src="script.js"></script>
      
    
    </body>
</html>

