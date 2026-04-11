<?php
session_start(); // Always start session before any output
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RPATS - Aroroy</title>

    <!-- Bootstrap CSS CDN -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles/style.css">

    <!-- Optional Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>

    <?php include 'navbar.php';?>

    <!-- Welcome Card -->
    <div class="card1 bg-primary">
        <div class="flex-fill">
            <h1 class="text-center text-light pt-2">ENHANCED REAL PROPERTY ASSESSMENT and TAXATION SYSTEM (ERPATS)</h1>
            <p>A web-application system that holds a centralized database of all real property units in the municipality where assessment transactions are made easier and more reliable thus keeping together both appraisal and assessment division. It also contains all the records from each revision to make researching easy and more efficient. A system that can also complete the General Revision of real property records more accurately in a shorter period of time.<br>
            ERPATS also connects the Assessor’s Office with the Treasurer’s Office and Accounting Office for an easier, more efficient and credible tax collection.</p>
            <p>Experience hassle-free real property transactions today!</p>
        </div>
        <div>
            <img src="photos/MASSO.jpg" alt="Assessor Aroroy">
        </div>
    </div>

    <!-- About / Officials Section -->
    <div class="container-fluid about" id="about">
        <div class="row justify-content-center text-center">
            <div class="col-md-3 mission">
                <h2>Mission</h2>
                <p>We, the Municipal Assessor's Office, are committed to providing reliable and equitable property assessment services.  Through professional integrity, advance technology, and community engagement, we aim to ensure accurate valuation, facilitate efficient tax administration, and contribute to the municipality's economic growth and social progress.</p>
            </div>

            <div class="col-md-6 slider-container">
                <h2>MASSO Office Personnel</h2>
                <div class="slider" id="slider">
                    <div class="official-card">
                        <img src="Personnel Photos/Engr.Rex.png" alt="Municipal Assessor">
                        <div class="position"><b>Engr. Rex R. Codilla, REA</b></div>
                        <div>Municipal Assessor</div>
                    </div>
                    <div class="official-card">
                        <img src="Personnel Photos/marius.jpg" alt="Asst. Municipal Assessor">
                        <div class="position"><b>Marius B. Dela Cruz, REA</b></div>
                        <div>Asst. Municipal Assessor</div>
                        
                    </div>
                        <div class="official-card">
                        <img src="Personnel Photos/henry.jpg" alt="Taxmapper I">
                        <div class="position"><b>Henry C. Lim, Jr., REA</b></div>
                        <div>Taxmapper I</div>
                        
                    </div>            
                    <div class="official-card">
                        <img src="Personnel Photos/fhereen.jpg" alt="Draftsman I">
                        <div class="position"><b>Fhereen J. Lim</b></div>
                        <div>Draftsman I</div>
                        
                    </div>            
                    <div class="official-card">
                        <img src="Personnel Photos/marissa.jpg" alt="Taxmapping Aide">
                        <div class="position"><b>Marissa M. Mariano</b></div>
                        <div>Taxmapping Aide</div>
                        
                    </div>            
                    <div class="official-card">
                        <img src="Personnel Photos/Enrique.jpg" alt="LAOO III">
                        <div class="position"><b>Enrique O. Legaspi, Jr.</b></div>
                        <div>LAOO III</div>
                        
                    </div>            
                    <div class="official-card">
                        <img src="Personnel Photos/rene.jpg" alt="Assessment Clerk III">
                        <div class="position"><b>Renerio S. Cortes</b></div>
                        <div>Assessment Clerk III</div>
                        
                    </div>            
                    <div class="official-card">
                        <img src="Personnel Photos/jen.jpg" alt="Office Aide">
                        <div class="position"><b>Jennifer E. Berja</b></div>
                        <div>Office Aide</div>
                        
                    </div>            
                    <div class="official-card">
                        <img src="Personnel Photos/jack.jpg" alt="Office Aide">
                        <div class="position"><b>Jackie Lou M. Domalaon</b></div>
                        <div>Office Aide</div>
                        
                    </div>
                    <div class="official-card">
                        <img src="Personnel Photos/megz.jpg" alt="Office Aide">
                        <div class="position"><b>Miguela O. Inopia</b></div>
                        <div>Office Aide</div>
                        
                    </div> 
                </div>
                <button class="arrow left" onclick="moveSlide(-1)">&#10094;</button>
                <button class="arrow right" onclick="moveSlide(1)">&#10095;</button>
            </div>

            <div class="col-md-3 vission">
                <h2>Vision</h2>
                <p>To be a leader in property assessment and valuation, promoting fairness, accuracy, and transparency in support of equitable taxation and sustainabie development for the Municipality of Aroroy.</p>
            </div>
        </div>
    </div>

    <?php include 'footer.php';?>

    <!-- Bootstrap JS and script -->
    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        let currentSlide = 0;
        const slider = document.getElementById('slider');
        const totalSlides = document.querySelectorAll('.official-card').length;

        function moveSlide(direction) {
            currentSlide += direction;
            if (currentSlide < 0) currentSlide = totalSlides - 1;
            else if (currentSlide >= totalSlides) currentSlide = 0;
            updateSlide();
        }

        function updateSlide() {
            const offset = -currentSlide * 100;
            slider.style.transform = `translateX(${offset}%)`;
        }

        setInterval(() => moveSlide(1), 4000);

        const chatMessages = document.getElementById('chatMessages');
        const userMessageInput = document.getElementById('userMessage');

        function sendMessage() {
            const message = userMessageInput.value.trim();
            if (message === "") return;
            const userMsgDiv = document.createElement('div');
            userMsgDiv.classList.add('message', 'user-message');
            userMsgDiv.textContent = message;
            chatMessages.appendChild(userMsgDiv);
            userMessageInput.value = "";
            setTimeout(() => {
                const replyMsgDiv = document.createElement('div');
                replyMsgDiv.classList.add('message', 'staff-message');
                replyMsgDiv.textContent = "Thank you for your message! We’ll get back to you soon.";
                chatMessages.appendChild(replyMsgDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 1000);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        userMessageInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendMessage();
        });
    </script>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('logout') === '1') {
            alert("Successfully logged out of session!");
            // Optionally remove the URL parameter
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>

    <script>
        function sendMessage() {
            const input = document.getElementById("userMessage");
            const message = input.value.trim();
            if (!message) return;

            const chatMessages = document.getElementById("chatMessages");

            // Display user's message
            const userDiv = document.createElement("div");
            userDiv.className = "message user-message text-end mb-2";
            userDiv.innerText = "🧑 " + message;
            chatMessages.appendChild(userDiv);

            // Clear input
            input.value = "";
            input.focus();

            // Scroll to bottom
            chatMessages.scrollTop = chatMessages.scrollHeight;

            // Send message to PHP chatbot backend
            fetch("chatbot.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "message=" + encodeURIComponent(message)
            })
            .then(response => response.text())
            .then(reply => {
                const botDiv = document.createElement("div");
                botDiv.className = "message staff-message text-start mb-2";
                botDiv.innerText = "👩‍💼 " + reply;
                chatMessages.appendChild(botDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            });
        }
    </script>
    
</body>
</html>
