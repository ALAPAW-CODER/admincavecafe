<?php
// YOU MUST START THE SESSION FIRST
session_start();


// Redirect if already logged in (from session)
if (isset($_SESSION['admin_logged_in'])) {
    header('Location: orders.php');
    exit();
}


$error_message = '';
$success_message = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    // Simple validation - replace with database validation
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;

        // --- NEW "REMEMBER ME" LOGIC ---
        if (isset($_POST['remember'])) {
            // User checked the box: set a cookie for 7 days
            // In a real app, this would be a secure, unique token
            setcookie('remember_user', $username, time() + (86400 * 7), "/"); // 7 days
        } else {
            // User did not check the box: clear any existing cookie
            setcookie('remember_user', '', time() - 3600, "/");
        }
        // --- END NEW LOGIC ---

        header('Location: orders.php');
        exit();
    } else {
        $error_message = 'Invalid username or password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Cave Café</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/8196c78746.js" crossorigin="anonymous"></script>
    <link rel="icon" type="image/png" href="../img/logo.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cafe: {
                            light: '#F8E9D2',
                            dark: '#D7B894',
                            text: '#4B2E19',
                            mocha: '#6F4E37' // Added a richer brown
                        }
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'] // Use Poppins as default
                    }
                }
            }
        }
    </script>
</head>

<body class="font-sans bg-[url('../img/interior-malvar.png')] bg-cover bg-center">

    <div class="min-h-screen flex justify-center items-center bg-cafe-text/30">

        <div class="bg-white/80 backdrop-blur-md shadow-2xl overflow-hidden w-full max-w-sm mx-4 rounded-3xl relative z-10">

            <div class="bg-cafe-text text-cafe-light p-10 text-center">
                <img src="../img/logo.png" alt="Cave Café Logo" class="w-20 h-20 mx-auto mb-4 rounded-full shadow-lg border-2 border-cafe-light/50">
                <h1 class="text-2xl font-bold">Cave Café Admin</h1>
                <p class="text-sm opacity-80">Secure Login Portal</p>
            </div>

            <div class="p-10 space-y-5">
                <?php if (!empty($error_message)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg text-sm flex items-center">
                        <i class="fa-solid fa-circle-exclamation mr-2"></i>
                        <span><?php echo htmlspecialchars($error_message); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success_message)): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg text-sm">
                        <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" class="space-y-5">

                    <div class="relative">
                        <label for="username" class="block mb-2 text-cafe-text font-medium text-sm">Username</label>
                        <span class="absolute left-3 top-10 text-cafe-text/50">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <input type="text" id="username" name="username" placeholder="Enter your username" required
                            class="w-full pl-10 pr-4 py-3 bg-white/50 border border-cafe-dark/40 rounded-xl focus:outline-none focus:bg-white focus:border-cafe-mocha focus:ring-2 focus:ring-cafe-mocha/50 text-sm text-cafe-text placeholder:text-cafe-text/60">
                    </div>

                    <div class="relative">
                        <label for="password" class="block mb-2 text-cafe-text font-medium text-sm">Password</label>
                        <span class="absolute left-3 top-10 text-cafe-text/50">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required
                            class="w-full pl-10 pr-4 py-3 bg-white/50 border border-cafe-dark/40 rounded-xl focus:outline-none focus:bg-white focus:border-cafe-mocha focus:ring-2 focus:ring-cafe-mocha/50 text-sm text-cafe-text placeholder:text-cafe-text/60">
                        <button type="button" id="togglePassword" class="absolute right-3 top-10 text-cafe-text/50 cursor-pointer">
                            <i id="toggleIcon" class="fa-solid fa-eye"></i>
                        </button>
                    </div>

                    <div class="flex items-center">
                        <!-- The 'name' attribute is 'remember' -->
                        <input type="checkbox" id="remember" name="remember" class="mr-2 text-cafe-text focus:ring-cafe-mocha">
                        <label for="remember" class="text-cafe-text font-normal cursor-pointer text-sm">Remember me</label>
                    </div>

                    <button type="submit"
                        class="w-full py-3 bg-cafe-text text-cafe-light rounded-xl font-bold text-base cursor-pointer hover:bg-cafe-mocha hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                        Login
                    </button>
                </form>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const password = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (togglePassword) {
                togglePassword.addEventListener('click', function() {
                    // Toggle the type attribute
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);

                    // Toggle the icon
                    if (type === 'password') {
                        toggleIcon.classList.remove('fa-eye-slash');
                        toggleIcon.classList.add('fa-eye');
                    } else {
                        toggleIcon.classList.remove('fa-eye');
                        toggleIcon.classList.add('fa-eye-slash');
                    }
                });
            }
        });
    </script>
</body>

</html>