<!-- Navbar -->
<nav class="navbar bg-primary navbar-expand-lg p-1">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap">
        <!-- Logo -->
        <img src="photos/LGU logo.png" alt="Logo" height="40" />

        <!-- Toggler button (hamburger menu) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
            aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu links -->
        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto w-100 justify-content-evenly">
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="index.php">
                        <img src="icons/home.png" alt="Home"> HOME
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="#contact">
                        <img src="icons/database.png" alt="Contact"> RECORDS
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="services.php">
                        <img src="icons/services.png" alt="Services"> ASSESSMENT
                    </a>
                </li>
                <?php if (isset($_SESSION['account_type']) && $_SESSION['account_type'] === 'admin'): ?>
                    <a class="nav-link d-flex align-items-center gap-2" href="residents.php">
                        <img src="icons/entities.png" alt="Residents"> ENTITIES
                    </a>
                <?php endif; ?>
                <!-- Login / Logout Button -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a class="nav-link d-flex align-items-center gap-2" href="logout.php">
                        <img src="icons/user.png" alt="User"> LOG-OUT
                    </a>
                <?php else: ?>
                    <a class="nav-link d-flex align-items-center gap-2" href="login.php">
                        <img src="icons/user.png" alt="User"> LOG-IN
                    </a>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<style>
    body {
			font-family: 'Montserrat', sans-serif;
		}

    nav {
        height: auto;
        width: auto;
        display: flex;
        align-items: center;
        gap: 100px;
        padding: 10px;
        color: #12cff0;

    }

    .navbar .nav-link {
        color: white !important;
    }

    nav img {
        height: 60px;
        width: auto;
    }

    .navbar .nav-link img {
        filter: brightness(0) invert(1); /* turns icon white */
        transition: filter 0.3s ease;
    }

    .navbar .nav-link:hover img {
        filter: none; /* original icon color */
    }

    .navbar .nav-link:hover {
        color: black !important;
    }

    nav a {
        position: relative;
        text-decoration: none;
        font-size: 50px;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
    }

    /* Underline effect (CENTER TO LEFT & RIGHT) */
    nav a:after {
        content: "";
        position: absolute;
        background-color: black;
        height: 3px;
        width: 0;
        left: 50%;
        bottom: -10px;
        transition: all 0.4s ease;
        transform: translateX(-50%);
    }

    /* Expand the line from CENTER to LEFT and RIGHT */
    nav a:hover:after {
        width: 100%;
    }

    /* FOOTER */
    footer {
        font-family: 'Montserrat', sans-serif;
        background-color: #f4f4f4;
        color: #121111;
        padding: 20px 0;
        margin-top: 55px; /* replaces fixed margin */
    }

    footer p {
        margin-bottom: 0;
    }

</style>