<?php
$error_message = "";
if (isset($_GET['error'])) {
    if ($_GET['error'] == 'notfound') {
        $error_message = "This email does not exist.";
    } elseif ($_GET['error'] == 'wrongpassword') {
        $error_message = "Incorrect password. Please try again.";
    } elseif ($_GET['error'] == 'exists') {
        $error_message = "This email is already registered.";
    } elseif ($_GET['error'] == 'failed') {
        $error_message = "Registration failed. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Field Visits Management System - Eastern Province Municipality</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        
        <div class="left-section">
            <div class="form-card">
                <div class="card-header">
                    <h2>Welcome</h2>
                    <p id="form-subtitle">Log in to access the system</p>
                </div>

                <?php if (!empty($error_message)): ?>
                    <div class="error-alert" style="background-color: #fef2f2; border: 1px solid #fca5a5; color: #b91c1c; padding: 10px 15px; border-radius: 6px; margin-bottom: 20px; font-family: 'Cairo', sans-serif; font-size: 14px; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span><?php echo $error_message; ?></span>
                    </div>
                <?php endif; ?>

                <div class="tab-container">
                    <button type="button" id="tab-login" class="tab-btn active" onclick="switchTab('login')">Login</button>
                    <button type="button" id="tab-register" class="tab-btn" onclick="switchTab('register')">Sign Up</button>
                </div>

                <form action="auth.php" method="POST" id="auth-form">
                    <input type="hidden" name="action" id="form-action" value="login">

                    <div class="input-group" id="group-fullname" style="display: none;">
                        <label for="fullname">Full Name</label>
                        <input type="text" id="fullname" name="fullname" placeholder="Eng. Renad">
                    </div>

                    <div class="input-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="engineer@Renad.gov.sa" required>
                    </div>

                    <div class="input-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <button type="submit" class="submit-btn" id="submit-btn">Login</button>
                </form>
            </div>
        </div>

        <div class="right-section">
            <div class="brand-header">
                <div class="brand-text">
                    <span class="sub-title">Kingdom of Saudi Arabia</span>
                    <span class="main-title">Eastern Province Municipality</span>
                </div>
                <div class="brand-logo">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
            </div>

            <div class="main-content">
                <h1>Engineering Field Visits<br>Management System</h1>
                <p class="description">Quality management system for tracking construction projects, documenting field visits, and technical notes.</p>
                
                <div class="features-buttons">
                    <div class="feature-btn">Project Management</div>
                    <div class="feature-btn">Visit Documentation</div>
                    <div class="feature-btn">Notes Tracking</div>
                </div>
            </div>

            <div class="footer-text">
                &copy; 2026 Eastern Province Municipality
            </div>
        </div>

    </div>

    <script>
        function switchTab(type) {
            const tabLogin = document.getElementById('tab-login');
            const tabRegister = document.getElementById('tab-register');
            const groupFullname = document.getElementById('group-fullname');
            const fullnameInput = document.getElementById('fullname');
            const submitBtn = document.getElementById('submit-btn');
            const formAction = document.getElementById('form-action');
            const formSubtitle = document.getElementById('form-subtitle');

            if (type === 'login') {
                tabLogin.classList.add('active');
                tabRegister.classList.remove('active');
                
                groupFullname.style.display = 'none';
                fullnameInput.removeAttribute('required');
                
                submitBtn.textContent = 'Login';
                formAction.value = 'login';
                formSubtitle.textContent = 'Log in to access the system';
            } else {
                tabRegister.classList.add('active');
                tabLogin.classList.remove('active');
                
                groupFullname.style.display = 'block';
                fullnameInput.setAttribute('required', 'required');
                
                submitBtn.textContent = 'Sign Up';
                formAction.value = 'register';
                formSubtitle.textContent = 'Create an account to access the system';
            }
        }
    </script>
</body>
</html>