<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="fontawesome/css/all.css"> <!-- Font awesome css -->	
		<script type="text/javascript" >
			$(document).ready(function()
			{
				$('#LoginForm').on('submit', function(e) {
					e.preventDefault();
					$("#animation").show();
					$("#feedback").hide();
					$.ajax({
						url : $(this).attr('action') || window.location.pathname,
						type: "POST",
						data: $(this).serialize(),
						success: function (data) {
							$("#animation").hide();
							var obj = $.parseJSON(data);
							var feedback = obj['feedback'];
							var response = obj['response'];
							if(feedback==1){
								$("#feedback").html("<div class='success'><p>"+response+"<a onClick='hide_feedback()' class='cursor'><i class='fas fa-times'></i></a></p></div>");
								$("#feedback").show();
								var timer = setTimeout(function() {
									window.location.href="<?php echo $fns->portal();?>";/**<<when person logs in */
								}, 3000);
							}else{
								$("#feedback").html("<div class='error'><p>"+response+"<a onClick='hide_feedback()' class='cursor'><i class='fas fa-times'></i></a></p></div>");
								$("#feedback").show();
							}
						},
						error: function (jXHR, textStatus, errorThrown) {
							alert(errorThrown);
						}
					});
				});
			});
		</script>
		<script>
			function toggle(div){
				var status = document.getElementById(div).style.display;
				if(status=="none"){
					document.getElementById(div).style.display="block";
				}else{
					document.getElementById(div).style.display="none";
				}
			}
			function hide_feedback(){
				$("#feedback").hide();
			}
			function hide_dialog(){
				$("#dialog").hide();
			}
		</script>
</head>
<body>
    <div class="header-section">
        <h1>Library Management System</h1>
        <p class="header-subtitle">Manage your library collection and borrowing with ease</p>
    </div>
    
    
        <?php endif; ?>

        <!-- Signup Form -->
        <div class="form-container signup-container">
            <form action="signup.php" method="POST">
                <h2>Create Account</h2>
                <p class="subtitle">Join our library community</p>
                <div class="input-group">
                    <input type="text" name="name" placeholder="Full Name" required />
                </div>
                <div class="input-group">
                    <input type="email" name="email" placeholder="Email Address" required />
                </div>
                <div class="input-group">
                    <input type="tel" name="phone" placeholder="Phone Number" />
                </div>
                <div class="input-group password-group">
                    <input type="password" name="password" placeholder="Password" required minlength="6" id="signupPassword" />
                    <span class="toggle-password" onclick="togglePassword('signupPassword', this)">👁️</span>
                </div>
                <button type="submit">Sign Up</button>
            </form>
        </div>

        <!-- Member Login Form -->
        <div class="form-container login-container">
            <form action="login.php" method="POST" id="memberLoginForm">
                <div class="library-icon">📚</div>
                <h2>Welcome Back</h2>
                <p class="subtitle">Member Login</p>
                <div class="input-group">
                    <input type="email" name="email" placeholder="Email Address" required />
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required />
                </div>
                <button type="submit">Sign In</button>
                <div class="switch-mode">
                    <p>Are you a librarian? <span class="link" id="switchToLibrarian">Login as Librarian</span></p>
                </div>
            </form>

            <!-- Librarian Login Form -->
            <form action="librarian_login.php" method="POST" id="librarianLoginForm" style="display: none;">
                <div class="library-icon">👨‍💼</div>
                <h2>Librarian Portal</h2>
                <p class="subtitle">Staff Login</p>
                <div class="input-group">
                    <input type="text" name="librarian_id" placeholder="Librarian ID" required />
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required />
                </div>
                <button type="submit">Access Portal</button>
                <div class="switch-mode">
                    <p>Are you a member? <span class="link" id="switchToMember">Login as Member</span></p>
                </div>
            </form>
        </div>

        <!-- Overlay Panel -->
        <div class="overlay-container">
            <div class="overlay">
                <!-- Left Overlay Panel (Sign In) -->
                <div class="overlay-panel overlay-left">
                    <div class="library-icon">📖</div>
                    <h2>Already a Member?</h2>
                    <p>Sign in to continue your reading journey and manage your borrowed books</p>
                    <button class="ghost-button" id="signIn">Sign In</button>
                </div>
                
                <!-- Right Overlay Panel (Sign Up) -->
                <div class="overlay-panel overlay-right">
                    <div class="library-icon">📚</div>
                    <h2>New to Our Library?</h2>
                    <p>Create an account to explore our vast collection and start borrowing books today</p>
                    <button class="ghost-button" id="signUp">Sign Up</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // These JavaScript functions are REQUIRED for the animations
        // They cannot be replaced with PHP as they handle client-side interactions
        
        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');
        const container = document.getElementById('container');
        const switchToLibrarian = document.getElementById('switchToLibrarian');
        const switchToMember = document.getElementById('switchToMember');
        const memberLoginForm = document.getElementById('memberLoginForm');
        const librarianLoginForm = document.getElementById('librarianLoginForm');

        // Switch between signup and login
        signUpButton.addEventListener('click', () => {
            container.classList.add('signup-mode');
        });

        signInButton.addEventListener('click', () => {
            container.classList.remove('signup-mode');
        });

        // Switch between member and librarian login
        switchToLibrarian.addEventListener('click', () => {
            memberLoginForm.style.display = 'none';
            librarianLoginForm.style.display = 'flex';
        });

        switchToMember.addEventListener('click', () => {
            librarianLoginForm.style.display = 'none';
            memberLoginForm.style.display = 'flex';
        });
    </script>
    </div>
		<div class="feedback-box" style="margin:10px 0px 10px 0px;">
			<div id="animation">
				<div class="spinner"></div>
			</div>
		</div>
		<div id="feedback"></div>
	</body>
	<div>
		<span></span>
	</div>
</body>
</html>