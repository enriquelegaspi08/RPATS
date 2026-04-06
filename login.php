<?php
session_start();
require 'config.php';

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION["user_id"] = $user["id"];
          $_SESSION["email"] = $user["email"];
          $_SESSION["name"] = $user["name"];
          $_SESSION["account_type"] = $user["account_type"];
        
        // Set a success message in the session
        $successMessage = "Login successful! Welcome, " . $_SESSION['name'] . "! Redirecting to Home Page...";
    } else {
        // Return a generic error to avoid revealing which part is wrong
        $errorMessage = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Login</title>

	<!-- Font Awesome -->
	<link href="css/bootstrap.min.css" rel="stylesheet">

	<style>
		body {
			font-family: 'Montserrat', sans-serif;
			background: #f6f5f7;
			flex-direction: column;
		}

        /* Base setup: flex row on desktop */
        .container {
            display: flex;
            position: relative;
            width: 100%;
            max-width: 900px;
            min-height: 600px;
            margin: auto;
            margin-top: 20px;
            border-radius: 10px;
            box-shadow: 0 14px 28px rgba(0,0,0,0.25),
                        0 10px 10px rgba(0,0,0,0.22);
            overflow: hidden;
            background-color: #fff;
        }

		form {
			background-color: #fff;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			text-align: center;
			padding: 40px 30px;
			width: 100%;
			height: 100%;
		}

		h1 {
			margin: 0;
		}

		input {
			background-color: #eee;
			border: none;
			padding: 12px 15px;
			margin: 8px 0;
			width: 100%;
			border-radius: 5px;
		}

		button {
			border-radius: 20px;
			border: 1px solid #2f52a3;
			background-color: #2f52a3;
			color: #fff;
			font-size: 12px;
			font-weight: bold;
			padding: 12px 45px;
			letter-spacing: 1px;
			text-transform: uppercase;
			cursor: pointer;
			transition: transform 80ms ease-in;
			margin-top: 10px;
		}

		button.ghost {
			background-color: transparent;
			border-color: #fff;
		}

		.social-container {
			margin: 20px 0;
		}

		.social-icon {
			width: 40px;
			height: 40px;
			border-radius: 50%;
			margin: 0 5px;
			transition: 0.3s;
		}

		.social-icon:hover {
			filter: brightness(0) saturate(100%) invert(23%) sepia(86%) saturate(835%) hue-rotate(191deg) brightness(88%) contrast(92%);
		}

		.form-container {
			position: absolute;
			top: 0;
			height: 100%;
			width: 50%;
			transition: all 0.6s ease-in-out;
		}

		.sign-in-container {
			left: 0;
			z-index: 2;
		}

		.sign-up-container {
			left: 0;
			opacity: 0;
			z-index: 1;
		}

		.container.right-panel-active .sign-in-container {
			transform: translateX(100%);
		}

		.container.right-panel-active .sign-up-container {
			transform: translateX(100%);
			opacity: 1;
			z-index: 5;
			animation: show 0.6s;
		}

		@keyframes show {
			0%, 49.99% { opacity: 0; z-index: 1; }
			50%, 100% { opacity: 1; z-index: 5; }
		}

		.overlay-container {
			position: absolute;
			top: 0;
			left: 50%;
			width: 50%;
			height: 100%;
			overflow: hidden;
			transition: transform 0.6s ease-in-out;
			z-index: 100;
		}

		.container.right-panel-active .overlay-container {
			transform: translateX(-100%);
		}

		.overlay {
			background: #2f52a3;
			color: #fff;
			position: relative;
			left: -100%;
			height: 100%;
			width: 200%;
			transform: translateX(0);
			transition: transform 0.6s ease-in-out;
		}

		.container.right-panel-active .overlay {
			transform: translateX(50%);
		}

		.overlay-panel {
			position: absolute;
			display: flex;
			align-items: center;
			justify-content: center;
			flex-direction: column;
			text-align: center;
			top: 0;
			height: 100%;
			width: 50%;
			padding: 0 40px;
			transform: translateX(0);
			transition: transform 0.6s ease-in-out;
		}

		.overlay-left {
			transform: translateX(-20%);
		}

		.container.right-panel-active .overlay-left {
			transform: translateX(0);
		}

		.overlay-right {
			right: 0;
			transform: translateX(0);
		}

		.container.right-panel-active .overlay-right {
			transform: translateX(20%);
		}

		/* Responsive behavior below 768px */
        /* Hide the overlay on mobile */
        @media (max-width: 767px) {
            .overlay-container {
                display: none !important;
            }

            .form-container {
                position: static !important;
                width: 100% !important;
                transform: none !important;
                opacity: 1 !important;
                z-index: auto !important;
                display: none; /* hidden by default */
            }

            .form-container.active {
                display: block !important;
            }

            .container {
                display: block;
            }

            .mobile-toggle {
                margin-top: 20px;
                margin-bottom: 10px;
                display: flex;
                justify-content: center;
            }

            .toggle-buttons {
                background-color: #2f52a3;
                border-radius: 30px;
                display: flex;
                gap: 10px;
                padding: 5px;
                margin-bottom: 10px;
            }

            .toggle-btn {
                flex: 1;
                padding: 10px 20px;
                border: none;
                border-radius: 30px;
                background-color: transparent;
                color: white;
                font-weight: bold;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .toggle-btn.active {
                background-color: #fff;
                color: #2f52a3;
            }
        }
	</style>
</head>
<body>
	<?php include 'navbar.php';?>

	<div class="container" id="container">
        <!-- Toggle buttons for mobile only -->
        <div class="mobile-toggle d-md-none text-center">
            <div class="toggle-buttons">
                <button id="mobileSignIn" class="toggle-btn active  m-1">Sign In</button>
                <button id="mobileSignUp" class="toggle-btn  m-1">Sign Up</button>
            </div>
        </div>

		<div class="form-container sign-up-container">
			<form action="register.php" method="POST">
				<h1>Create Account</h1>
				<div class="social-container">
					<a href="https://www.facebook.com/login.php" target="_blank"><img src="icons/facebook.png" class="social-icon"></a>
					<a href="https://accounts.google.com/signin" target="_blank"><img src="icons/google-logo.png" class="social-icon"></a>
				</div>
				<span>or use your email for registration</span>
				<input type="text" name="name" placeholder="Name" required>
				<input type="text" name="address" placeholder="Address" required>
				<input type="email" name="email" placeholder="Email" required>
				<input type="password" name="password" placeholder="Password" required>
				<input type="password" name="confirm" placeholder="Confirm Password" required>
				<button type="submit">Sign Up</button>
			</form>
		</div>

		<div class="form-container sign-in-container">
			<form action="login.php" method="POST">
                <?php if (!empty($successMessage)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $successMessage; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <script>
                        setTimeout(function() {
                            window.location.href = "index.php";
                        }, 3000); // Redirect after 3 seconds
                    </script>
                <?php endif; ?>

                <?php if (!empty($errorMessage)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $errorMessage; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

				<h1>Sign in</h1>
				<div class="social-container">
					<a href="https://www.facebook.com/login.php" target="_blank"><img src="icons/facebook.png" class="social-icon"></a>
					<a href="https://accounts.google.com/signin" target="_blank"><img src="icons/google-logo.png" class="social-icon"></a>
				</div>
				<span>or use your account</span>
				<input type="email" name="email" placeholder="Email" required>
				<input type="password" name="password" placeholder="Password" required>
				<a href="#">Forgot your password?</a>
				<button type="submit">Sign In</button>
			</form>
		</div>

		<div class="overlay-container">
			<div class="overlay">
				<div class="overlay-panel overlay-left">
					<h1>Welcome Back!</h1>
					<p>To keep connected with us, please login with your personal info.</p>
					<button class="ghost" id="signIn">Sign In</button>
				</div>
				<div class="overlay-panel overlay-right">
					<h1>Hello, Guest!</h1>
					<p>Enter your personal details and start your journey with us.</p>
					<button class="ghost" id="signUp">Sign Up</button>
				</div>
			</div>
		</div>
	</div>

    <?php include 'footer.php';?>

    <script src="js/bootstrap.bundle.min.js"></script>

	<!-- JS toggle logic -->
	<script>
		const signUpButton = document.getElementById('signUp');
		const signInButton = document.getElementById('signIn');
		const container = document.getElementById('container');

		// desktop overlay logic
        if (signUpButton && signInButton) {
            signUpButton.addEventListener('click', () => {
                container.classList.add("right-panel-active");
            });

            signInButton.addEventListener('click', () => {
                container.classList.remove("right-panel-active");
            });
        }

        // mobile toggle logic
        const mobileSignIn = document.getElementById('mobileSignIn');
        const mobileSignUp = document.getElementById('mobileSignUp');
        const signInForm = document.querySelector('.sign-in-container');
        const signUpForm = document.querySelector('.sign-up-container');

        if (mobileSignIn && mobileSignUp) {
            signInForm.classList.add('active');
            mobileSignIn.classList.add('active');

            mobileSignIn.addEventListener('click', () => {
                signInForm.classList.add('active');
                signUpForm.classList.remove('active');
                mobileSignIn.classList.add('active');
                mobileSignUp.classList.remove('active');
            });

            mobileSignUp.addEventListener('click', () => {
                signUpForm.classList.add('active');
                signInForm.classList.remove('active');
                mobileSignUp.classList.add('active');
                mobileSignIn.classList.remove('active');
            });
        }
	</script>
</body>
</html>