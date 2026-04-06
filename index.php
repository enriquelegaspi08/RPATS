<?php
session_start(); // Always start session before any output
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Barangay Ambolong!</title>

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
            <h1 class="text-center text-light pt-2">REAL PROPERTY ASSESSMENT and TAXATION SYSTEM (RPATS)</h1>
            <p>A web-application system that holds a centralized database of all real property units in the municipality where assessment transactions are made easier and more reliable thus keeping together both appraisal and assessment division. It also contains all the records from each revision to make researching easy and more efficient. A system that can also complete the General Revision of real property records more accurately in a shorter period of time.<br>
            RPATS also connects the Assessor’s Office with the Treasurer’s Office and Accounting Office for an easier, more efficient and credible tax collection.</p>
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
                <p>Barangay Ambolong is commited to promoting the welfare of its residents by delivering efficient and transparent governance. We strive to enhance the quality of life through the implementation of sustainable programs and services that prioritize health, education, economic development, and environmental protection. By fostering active community participation and ensuring that gender equality and social justice are at the forefront of our initiatives, we aim to create a harmonious and empowered community.</p>
            </div>

            <div class="col-md-6 slider-container">
                <h2>Barangay Officials</h2>
                <div class="slider" id="slider">
                    <div class="official-card">
                        <img src="Barangay Officials/captain.png" alt="Barangay Captain">
                        <div class="position">Barangay Captain</div>
                        <div>Aldrin Calo</div>
                    </div>
                    <div class="official-card">
                        <img src="Barangay Officials/kagawad1.png" alt="Kagawad 1">
                        <div class="position">Kagawad</div>
                        <div>Adrian D. Calo</div>
                    </div>
                        <div class="official-card">
                        <img src="Barangay Officials/kagawad2.png" alt="Kagawad 2">
                        <div class="position">Kagawad</div>
                        <div>Mar E. Danao</div>
                    </div>            
                    <div class="official-card">
                        <img src="Barangay Officials/kagawad3.png" alt="Kagawad 3">
                        <div class="position">Kagawad</div>
                        <div>Darel P. Alburo</div>
                    </div>            
                    <div class="official-card">
                        <img src="Barangay Officials/kagawad4.png" alt="Kagawad 4">
                        <div class="position">Kagawad</div>
                        <div>Rey P. Yamson</div>
                    </div>            
                    <div class="official-card">
                        <img src="Barangay Officials/kagawad5.png" alt="Kagawad 5">
                        <div class="position">Kagawad</div>
                        <div>Alex Cedillo</div>
                    </div>            
                    <div class="official-card">
                        <img src="Barangay Officials/kagawad6.png" alt="Kagawad 6">
                        <div class="position">Kagawad</div>
                        <div>Fortunata C. Tariman</div>
                    </div>            
                    <div class="official-card">
                        <img src="Barangay Officials/kagawad8.png" alt="Kagawad 7">
                        <div class="position">Kagawad</div>
                        <div>Ronaldo C. Toress</div>
                    </div>            
                    <div class="official-card">
                        <img src="Barangay Officials/kagawad7.png" alt="SK Chairman">
                        <div class="position">SK Chairman</div>
                        <div>Kyle Joery S. Dela Peña</div>
                    </div>
                </div>
                <button class="arrow left" onclick="moveSlide(-1)">&#10094;</button>
                <button class="arrow right" onclick="moveSlide(1)">&#10095;</button>
            </div>

            <div class="col-md-3 vission">
                <h2>Vision</h2>
                <p>Barangay Ambolong envisions a peaceful progressive, and resilient community where every resident enjoys equitable opportunities for growth and development. We aspire to be a model barangay Ambolong in the Municipality of Aroroy where the spirit of unity, environmental stewardship and cultural heritage thrives, fostering a sustainable and inclusive future for all.</p>
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <div class="container-fluid contact-us my-3" id="contact">
        <div class="row justify-content-center">
            <div class="col-md-6 chat-container border rounded shadow-sm">
                <div class="chat-header bg-primary text-white p-2 rounded-top">
                    💬 Leave Us a Message
                </div>
                <div class="chat-messages p-3" id="chatMessages" style="height: 300px; overflow-y: auto; background: #f9f9f9;">
                    <div class="message staff-message mb-2 text-start">👩‍💼 Hello! How can we assist you today?</div>
                </div>
                <div class="chat-input d-flex p-2 border-top">
                    <input type="text" class="form-control" id="userMessage" placeholder="Type your message...">
                    <button class="btn btn-primary ms-2" onclick="sendMessage()">Send</button>
                </div>
            </div>

            <div class="col-md-4 contact-via mt-md-0">
                <div class="contact-header">Or Contact Us Via:</div>
                <div class="contact-item">
                    <img src="icons/email.png" alt="Email Icon">
                    <a href="mailto:barangay@email.com">barangay.ambolong@email.com</a>
                </div>
                <div class="contact-item">
                    <img src="icons/facebook.png" alt="Facebook Icon">
                    <a href="https://facebook.com/yourbarangay" target="_blank">facebook.com/barangay-ambolong</a>
                </div>
                <div class="contact-item">
                    <img src="icons/instagram.png" alt="Instagram Icon">
                    <a href="https://instagram.com/yourbarangay" target="_blank">instagram.com/barangay-ambolong</a>
                </div>
                <div class="contact-item">
                    <img src="icons/contact-us.png" alt="Phone Icon">
                    <a href="tel:+639123456789">+639123456789</a>
                </div>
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
