<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration - ShoppN</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .registration-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        
        .registration-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 600px;
        }
        
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .card-header h2 {
            margin: 0;
            font-size: 2rem;
            font-weight: 300;
        }
        
        .card-header p {
            margin: 0.5rem 0 0;
            opacity: 0.9;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .form-floating {
            margin-bottom: 1rem;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .btn-register:disabled {
            transform: none;
            box-shadow: none;
        }
        
        .login-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #eee;
        }
        
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .password-requirements {
            font-size: 0.875rem;
            color: #6c757d;
            margin-top: 0.5rem;
        }
        
        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
        }
    </style>
</head>
<body>
    <div class="registration-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <div class="registration-card">
                        <div class="card-header">
                            <h2><i class="fas fa-user-plus me-2"></i>Create Account</h2>
                            <p>Join ShoppN and start your shopping journey</p>
                        </div>
                        <div class="card-body">
                        <form method="POST" action="" class="mt-4" id="register-form">
                            <!-- Success Message Container -->
                            <div id="successMessage"></div>
                            
                            <!-- Error Message Container -->
                            <div id="errorMessages"></div>
                            
                            <!-- Registration Form -->
                            <form id="registerForm" novalidate>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="name" name="name" placeholder="Full Name" required maxlength="100">
                                            <label for="name"><i class="fas fa-user me-2"></i>Full Name</label>
                                            <div id="nameFeedback"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="email" class="form-control" id="email" name="email" placeholder="Email Address" required maxlength="50">
                                            <label for="email"><i class="fas fa-envelope me-2"></i>Email Address</label>
                                            <div id="emailFeedback"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                            <label for="password"><i class="fas fa-lock me-2"></i>Password</label>
                                            <div id="passwordFeedback"></div>
                                        </div>
                                        <div class="password-requirements">
                                            <small><i class="fas fa-info-circle me-1"></i>Password must be at least 9 characters with uppercase, lowercase, and number</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Confirm Password" required>
                                            <label for="confirmPassword"><i class="fas fa-lock me-2"></i>Confirm Password</label>
                                            <div id="confirmPasswordFeedback"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="country" name="country" placeholder="Country" required maxlength="30">
                                            <label for="country"><i class="fas fa-globe me-2"></i>Country</label>
                                            <div id="countryFeedback"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="city" name="city" placeholder="City" required maxlength="30">
                                            <label for="city"><i class="fas fa-map-marker-alt me-2"></i>City</label>
                                            <div id="cityFeedback"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-floating">
                                    <input type="tel" class="form-control" id="contact" name="contact" placeholder="Contact Number" required maxlength="15">
                                    <label for="contact"><i class="fas fa-phone me-2"></i>Contact Number</label>
                                    <div id="contactFeedback"></div>
                                </div>
                                
                                <div class="d-grid gap-2 mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg btn-register" id="submitBtn">
                                        <i class="fas fa-user-plus me-2"></i>Register
                                    </button>
                                </div>
                            </form>
                            
                            <div class="login-link">
                                <p>Already have an account? <a href="login/login.php"><i class="fas fa-sign-in-alt me-1"></i>Login here</a></p>
                            </div>
    </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom Registration JS -->
    <script src="js/register.js"></script>
</body>
</html>