<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KU University - Login</title>

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
   
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-600 to-purple-700 min-h-screen">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <!-- Background Decorations -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-md w-full space-y-8 z-10">
            <!-- Header Section -->
            <div class="text-center">
                <div class="mx-auto w-20 h-20 bg-white rounded-2xl shadow-xl flex items-center justify-center mb-4">
                    <i class="fas fa-graduation-cap text-3xl text-purple-600"></i>
                </div>
                <h2 class="text-3xl font-bold text-white">Welcome Back</h2>
                <p class="mt-2 text-white/80">Sign in to your account</p>
            </div>

            <!-- Login Card -->
            <div class="bg-white rounded-3xl shadow-2xl p-8 border border-white/20">
                <!-- Error Display -->
                @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl animate-pulse">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                        <span class="text-red-700 font-medium">{{ $errors->first() }}</span>
                    </div>
                </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('multi.login') }}" id="loginForm" class="space-y-6" novalidate>
                    @csrf

                    <!-- Role Selection -->
                    <div class="form-group">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Select Your Role</label>
                        <div class="grid grid-cols-3 gap-3" id="roleSelector">
                            <div class="role-option p-3 border-2 border-gray-200 rounded-xl text-center cursor-pointer transition-all duration-300 hover:border-purple-300"
                                 data-role="SuperAdmin">
                                <i class="fas fa-crown text-xl mb-2 text-yellow-500"></i>
                                <p class="text-sm font-medium text-gray-700">Super Admin</p>
                            </div>
                            <div class="role-option p-3 border-2 border-gray-200 rounded-xl text-center cursor-pointer transition-all duration-300 hover:border-blue-300"
                                 data-role="Admin">
                                <i class="fas fa-user-shield text-xl mb-2 text-blue-500"></i>
                                <p class="text-sm font-medium text-gray-700">Admin</p>
                            </div>
                            <div class="role-option p-3 border-2 border-gray-200 rounded-xl text-center cursor-pointer transition-all duration-300 hover:border-green-300"
                                 data-role="Teacher">
                                <i class="fas fa-chalkboard-teacher text-xl mb-2 text-green-500"></i>
                                <p class="text-sm font-medium text-gray-700">Teacher</p>
                            </div>
                        </div>
                        <input type="hidden" name="role" id="selectedRole" required>
                        <p class="error-message text-red-500 text-xs mt-2 hidden" id="roleError">
                            <i class="fas fa-exclamation-circle mr-1"></i>Please select a role
                        </p>
                    </div>

                    <!-- Email Field -->
                    <div class="form-group">
                        <div class="relative">
                            <input type="email"
                                   name="email"
                                   id="email"
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all duration-300 peer"
                                   placeholder=" "
                                   required
                                   autocomplete="email">
                            <label for="email" class="floating-label absolute left-4 text-gray-500 pointer-events-none transition-all duration-300 transform -translate-y-1/2 top-1/2 peer-focus:top-0 peer-focus:text-purple-600 peer-focus:bg-white peer-focus:px-2 peer-focus:text-sm peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-placeholder-shown:bg-transparent peer-placeholder-shown:px-0 bg-white px-2 text-sm">
                                <i class="fas fa-envelope mr-2"></i>Email Address
                            </label>
                        </div>
                        <p class="error-message text-red-500 text-xs mt-1 hidden" id="emailError">
                            <i class="fas fa-exclamation-circle mr-1"></i><span id="emailErrorText"></span>
                        </p>
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <div class="relative">
                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all duration-300 peer"
                                   placeholder=" "
                                   required
                                   minlength="4"
                                   autocomplete="current-password">
                            <label for="password" class="floating-label absolute left-4 text-gray-500 pointer-events-none transition-all duration-300 transform -translate-y-1/2 top-1/2 peer-focus:top-0 peer-focus:text-purple-600 peer-focus:bg-white peer-focus:px-2 peer-focus:text-sm peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-placeholder-shown:bg-transparent peer-placeholder-shown:px-0 bg-white px-2 text-sm">
                                <i class="fas fa-lock mr-2"></i>Password
                            </label>
                            <button type="button"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
                                    onclick="togglePasswordVisibility()">
                                <i class="fas fa-eye" id="passwordToggleIcon"></i>
                            </button>
                        </div>
                        <p class="error-message text-red-500 text-xs mt-1 hidden" id="passwordError">
                            <i class="fas fa-exclamation-circle mr-1"></i><span id="passwordErrorText"></span>
                        </p>
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input type="checkbox"
                                   id="remember"
                                   name="remember"
                                   class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                            <label for="remember" class="ml-2 text-sm text-gray-600 cursor-pointer">Remember me</label>
                        </div>
                        <a href="#" class="text-sm text-purple-600 hover:text-purple-500 font-medium transition-colors">
                            Forgot password?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            id="loginButton"
                            class="w-full py-3 px-4 bg-gradient-to-r from-purple-600 to-blue-600 text-white font-semibold rounded-xl hover:from-purple-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none disabled:shadow-none flex items-center justify-center">
                        <span id="buttonText">Sign In</span>
                        <div class="loading-spinner ml-2 hidden" id="buttonSpinner">
                            <i class="fas fa-spinner fa-spin"></i>
                        </div>
                    </button>

                    <!-- Return to Home Button -->
                    <a href="{{ route('home') }}"
                       class="w-full py-3 px-4 bg-gradient-to-r from-gray-600 to-gray-700 text-white font-semibold rounded-xl hover:from-gray-700 hover:to-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl flex items-center justify-center mt-4">
                        <i class="fas fa-home mr-2"></i>
                        <span>Return to Home Page</span>
                    </a>
                </form>

                <!-- Demo Credentials -->
                <div class="mt-6 p-4 bg-gray-50 rounded-xl border border-gray-200">
                    <h4 class="text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                        Demo Credentials
                    </h4>
                    <div class="space-y-1 text-xs text-gray-600">
                        <p><strong>Super Admin:</strong> superadmin@example.com / password</p>
                        <p><strong>Admin:</strong> admin@example.com / password</p>
                        <p><strong>Teacher:</strong> teacher@example.com / password</p>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center">
                <p class="text-white/60 text-sm">
                    &copy; {{ date('Y') }} KU University. All rights reserved.
                </p>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // DOM Elements
        const loginForm = document.getElementById('loginForm');
        const roleOptions = document.querySelectorAll('.role-option');
        const selectedRole = document.getElementById('selectedRole');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const loginButton = document.getElementById('loginButton');
        const buttonText = document.getElementById('buttonText');
        const buttonSpinner = document.getElementById('buttonSpinner');

        // Error Elements
        const roleError = document.getElementById('roleError');
        const emailError = document.getElementById('emailError');
        const emailErrorText = document.getElementById('emailErrorText');
        const passwordError = document.getElementById('passwordError');
        const passwordErrorText = document.getElementById('passwordErrorText');

        // Validation Functions
        function validateEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        function validatePassword(password) {
            return password.length >= 4;
        }

        function validateRole() {
            return selectedRole.value !== '';
        }

        // Role Selection Handler
        function initializeRoleSelection() {
            roleOptions.forEach(option => {
                option.addEventListener('click', function() {
                    // Remove selected styles from all options
                    roleOptions.forEach(opt => {
                        opt.classList.remove('border-purple-500', 'bg-purple-50', 'border-blue-500', 'bg-blue-50', 'border-green-500', 'bg-green-50');
                    });

                    // Add selected styles based on role
                    const role = this.dataset.role;
                    selectedRole.value = role;

                    switch(role) {
                        case 'SuperAdmin':
                            this.classList.add('border-purple-500', 'bg-purple-50');
                            break;
                        case 'Admin':
                            this.classList.add('border-blue-500', 'bg-blue-50');
                            break;
                        case 'Teacher':
                            this.classList.add('border-green-500', 'bg-green-50');
                            break;
                    }

                    // Hide role error
                    hideError(roleError);
                });
            });
        }

        // Error Handling Functions
        function showError(errorElement, message = '') {
            errorElement.classList.remove('hidden');
            if (message && errorElement.querySelector('span')) {
                errorElement.querySelector('span').textContent = message;
            }
        }

        function hideError(errorElement) {
            errorElement.classList.add('hidden');
        }

        function markFieldValid(field) {
            field.classList.remove('border-red-300');
            field.classList.add('border-green-300');
        }

        function markFieldInvalid(field) {
            field.classList.remove('border-green-300');
            field.classList.add('border-red-300');
        }

        function resetFieldStyle(field) {
            field.classList.remove('border-red-300', 'border-green-300');
            field.classList.add('border-gray-200');
        }

        // Real-time Validation
        function initializeRealTimeValidation() {
            // Email validation
            emailInput.addEventListener('blur', function() {
                if (!this.value) {
                    showError(emailError, 'Email is required');
                    markFieldInvalid(this);
                } else if (!validateEmail(this.value)) {
                    showError(emailError, 'Please enter a valid email address');
                    markFieldInvalid(this);
                } else {
                    hideError(emailError);
                    markFieldValid(this);
                }
            });

            // Password validation
            passwordInput.addEventListener('blur', function() {
                if (!this.value) {
                    showError(passwordError, 'Password is required');
                    markFieldInvalid(this);
                } else if (!validatePassword(this.value)) {
                    showError(passwordError, 'Password must be at least 4 characters');
                    markFieldInvalid(this);
                } else {
                    hideError(passwordError);
                    markFieldValid(this);
                }
            });

            // Reset styles on focus
            emailInput.addEventListener('focus', function() {
                resetFieldStyle(this);
                hideError(emailError);
            });

            passwordInput.addEventListener('focus', function() {
                resetFieldStyle(this);
                hideError(passwordError);
            });
        }

        // Form Validation
        function validateForm() {
            let isValid = true;

            // Validate role
            if (!validateRole()) {
                showError(roleError);
                isValid = false;
            }

            // Validate email
            if (!emailInput.value) {
                showError(emailError, 'Email is required');
                markFieldInvalid(emailInput);
                isValid = false;
            } else if (!validateEmail(emailInput.value)) {
                showError(emailError, 'Please enter a valid email address');
                markFieldInvalid(emailInput);
                isValid = false;
            }

            // Validate password
            if (!passwordInput.value) {
                showError(passwordError, 'Password is required');
                markFieldInvalid(passwordInput);
                isValid = false;
            } else if (!validatePassword(passwordInput.value)) {
                showError(passwordError, 'Password must be at least 4 characters');
                markFieldInvalid(passwordInput);
                isValid = false;
            }

            return isValid;
        }

        // Password Visibility Toggle
        function togglePasswordVisibility() {
            const icon = document.getElementById('passwordToggleIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Form Submission
        function initializeFormSubmission() {
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();

                if (validateForm()) {
                    // Show loading state
                    loginButton.disabled = true;
                    buttonText.textContent = 'Signing In...';
                    buttonSpinner.classList.remove('hidden');

                    // Add a small delay to show loading state
                    setTimeout(() => {
                        this.submit();
                    }, 1000);
                } else {
                    // Add shake animation to invalid fields
                    const invalidFields = this.querySelectorAll('.border-red-300');
                    invalidFields.forEach(field => {
                        field.classList.add('animate-shake');
                        setTimeout(() => {
                            field.classList.remove('animate-shake');
                        }, 500);
                    });
                }
            });
        }

        // Auto-fill previous values
        function initializeAutoFill() {
            @if(old('role'))
                const previousRole = "{{ old('role') }}";
                const roleElement = document.querySelector(`[data-role="${previousRole}"]`);
                if (roleElement) {
                    roleElement.click();
                }
            @endif

            @if(old('email'))
                emailInput.value = "{{ old('email') }}";
                // Trigger the floating label
                emailInput.dispatchEvent(new Event('input'));
            @endif
        }

        // Initialize everything when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            initializeRoleSelection();
            initializeRealTimeValidation();
            initializeFormSubmission();
            initializeAutoFill();

            // Add custom animation for shake effect
            const style = document.createElement('style');
            style.textContent = `
                @keyframes shake {
                    0%, 100% { transform: translateX(0); }
                    25% { transform: translateX(-5px); }
                    75% { transform: translateX(5px); }
                }
                .animate-shake {
                    animation: shake 0.5s ease-in-out;
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>
