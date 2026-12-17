@extends('frontend.layouts.master')
@section('title','Contact us ')
@section('content')

<style>
    .error-message {
        display: none;
        color: #e74c3c;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .success-message {
        display: none;
        color: #27ae60;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    input.error, select.error, textarea.error {
        border-color: #e74c3c;
        animation: shake 0.5s ease-in-out;
    }

    input.success, select.success, textarea.success {
        border-color: #27ae60;
    }

    .form-group {
        position: relative;
    }

    .phone-format-hint {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }
</style>
</head>
<body class="font-sans bg-gray-50 text-gray-800 transition-colors duration-300">
<!-- Scroll Progress Bar -->
<div id="progressBar" class="fixed top-0 left-0 h-1 bg-secondary z-50 transition-all duration-300" style="width: 0%"></div>

<!-- Hero Section -->
<section class="hero min-h-[60vh] bg-gradient-to-r from-primary/80 to-primary/90 bg-cover bg-center flex items-center justify-center text-center text-white relative overflow-hidden" style="background-image: url('https://images.unsplash.com/photo-1562774053-701939374585?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2064&q=80')">
    <div class="floating-shapes absolute top-0 left-0 w-full h-full overflow-hidden z-10">
        <div class="shape absolute rounded-full bg-secondary/10 w-20 h-20 top-1/5 left-1/10 animate-float"></div>
        <div class="shape absolute rounded-full bg-secondary/10 w-32 h-32 top-3/5 left-4/5 animate-float" style="animation-delay: 2s"></div>
        <div class="shape absolute rounded-full bg-secondary/10 w-16 h-16 top-4/5 left-1/5 animate-float" style="animation-delay: 4s"></div>
        <div class="shape absolute rounded-full bg-secondary/10 w-24 h-24 top-1/3 left-3/4 animate-float" style="animation-delay: 6s"></div>
    </div>
    <div class="hero-content max-w-4xl px-4 z-20">
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold mb-6 opacity-0 translate-y-8 animate-fade-up" style="animation-delay: 0.5s">Contact Us</h1>
        <p class="text-xl md:text-2xl mb-8 opacity-0 translate-y-8 animate-fade-up" style="animation-delay: 0.8s">Get in touch with Beijing University of Technology</p>
        <a href="#contact-form" class="inline-block px-8 py-3 bg-secondary text-white rounded-full font-semibold transition-all duration-300 hover:bg-blue-600 hover:-translate-y-1 hover:shadow-lg relative overflow-hidden opacity-0 translate-y-8 animate-fade-up" style="animation-delay: 1.1s">
            <span class="relative z-10">Send a Message</span>
        </a>
    </div>
</section>

<!-- Map Section - First Section (Full Width) -->
<section class="map-section w-full py-20 bg-white">
    <div class="w-full px-4">
        <div class="section-title text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-primary inline-block relative pb-3 after:content-[''] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-secondary">
                Our Location
            </h2>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Find us at our main campus in Beijing</p>
        </div>

        <div class="map-container rounded-xl overflow-hidden shadow-2xl max-w-6xl mx-auto">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3061.235842343372!2d116.4778123153345!3d39.87567979414215!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x35f052e17ad5f4a5%3A0x8b3c5a7e3c5b3b3b!2sBeijing%20University%20of%20Technology!5e0!3m2!1sen!2scn!4v1647856789015!5m2!1sen!2scn"
                width="100%"
                height="500"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

<!-- Get In Touch Section - Second Section -->
<section class="contact-info py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="section-title text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-primary inline-block relative pb-3 after:content-[''] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-secondary">
                Get In Touch
            </h2>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">We're here to help and answer any questions you might have. We look forward to hearing from you.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="contact-card info-card bg-white p-8 rounded-xl shadow-md text-center transition-all duration-300 hover:-translate-y-2 hover:shadow-lg opacity-0 translate-y-8">
                <div class="icon-wrapper w-16 h-16 bg-secondary rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-map-marker-alt text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-primary mb-4">Our Location</h3>
                <p class="text-gray-600">100 Pingleyuan, Chaoyang District<br>Beijing, China 100124</p>
            </div>

            <div class="contact-card info-card bg-white p-8 rounded-xl shadow-md text-center transition-all duration-300 hover:-translate-y-2 hover:shadow-lg opacity-0 translate-y-8">
                <div class="icon-wrapper w-16 h-16 bg-secondary rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-phone text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-primary mb-4">Phone Number</h3>
                <p class="text-gray-600">+86 10 6739 0000<br>+86 10 6739 1111</p>
            </div>

            <div class="contact-card info-card bg-white p-8 rounded-xl shadow-md text-center transition-all duration-300 hover:-translate-y-2 hover:shadow-lg opacity-0 translate-y-8">
                <div class="icon-wrapper w-16 h-16 bg-secondary rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-envelope text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-primary mb-4">Email Address</h3>
                <p class="text-gray-600">info@bjut.edu.cn<br>admissions@bjut.edu.cn</p>
            </div>

            <div class="contact-card info-card bg-white p-8 rounded-xl shadow-md text-center transition-all duration-300 hover:-translate-y-2 hover:shadow-lg opacity-0 translate-y-8">
                <div class="icon-wrapper w-16 h-16 bg-secondary rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-clock text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-primary mb-4">Office Hours</h3>
                <p class="text-gray-600">Mon - Fri: 8:00 AM - 5:00 PM<br>Sat: 9:00 AM - 1:00 PM</p>
            </div>
        </div>
    </div>
</section>
<!-- Send Us a Message Section -->
<section id="contact-form" class="contact-form-section w-full py-20 bg-white">
    @if (session('success'))
    <div class="mb-6 p-4 rounded-lg bg-green-100 text-green-700 text-center">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 p-4 rounded-lg bg-red-100 text-red-700">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <div class="w-full px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-primary inline-block relative pb-3
                           after:content-[''] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2
                           after:w-20 after:h-1 after:bg-secondary">
                    Send Us a Message
                </h2>
                <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
                    Fill out the form below and we'll get back to you as soon as possible.
                </p>
            </div>

            <!-- Contact Form -->
            <form id="messageForm"
                  method="POST"
                  action="{{ route('contact.store') }}"
                  class="space-y-6 bg-gray-50 p-8 rounded-xl shadow-lg">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- First Name -->
                    <div class="form-group">
                        <label for="first_name" class="block mb-2 font-medium text-gray-700">First Name *</label>
                        <input type="text" id="first_name" name="first_name"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg transition-all duration-300
                                      bg-white text-gray-800 focus:outline-none focus:border-secondary
                                      focus:ring-2 focus:ring-secondary/20"
                               placeholder="Your first name" required>
                    </div>

                    <!-- Last Name -->
                    <div class="form-group">
                        <label for="last_name" class="block mb-2 font-medium text-gray-700">Last Name *</label>
                        <input type="text" id="last_name" name="last_name"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg transition-all duration-300
                                      bg-white text-gray-800 focus:outline-none focus:border-secondary
                                      focus:ring-2 focus:ring-secondary/20"
                               placeholder="Your last name" required>
                    </div>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email" class="block mb-2 font-medium text-gray-700">Email Address *</label>
                    <input type="email" id="email" name="email"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg transition-all duration-300
                                  bg-white text-gray-800 focus:outline-none focus:border-secondary
                                  focus:ring-2 focus:ring-secondary/20"
                           placeholder="your.email@example.com" required>
                </div>

                <!-- Phone -->
                <div class="form-group">
                    <label for="phone" class="block mb-2 font-medium text-gray-700">Phone Number</label>
                    <input type="tel" id="phone" name="phone"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg transition-all duration-300
                                  bg-white text-gray-800 focus:outline-none focus:border-secondary
                                  focus:ring-2 focus:ring-secondary/20"
                           placeholder="(07) ******** or +93 7 ********">
                    <p class="text-sm text-gray-500 mt-1">
                        Format: (07) + 8 digits OR (+93) 7 + 8 digits
                    </p>
                </div>

                <!-- Message -->
                <div class="form-group">
                    <label for="message" class="block mb-2 font-medium text-gray-700">Message *</label>
                    <textarea id="message" name="message" rows="6"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg transition-all duration-300
                                     bg-white text-gray-800 focus:outline-none focus:border-secondary
                                     focus:ring-2 focus:ring-secondary/20"
                              placeholder="Your message..." maxlength="500" required></textarea>
                    <div class="flex justify-between text-sm text-gray-500 mt-1">
                        <span id="message-count">0/500 characters</span>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                    <button type="submit" id="submit-btn"
                            class="inline-block px-8 py-3 bg-secondary text-white rounded-full font-semibold
                                   transition-all duration-300 hover:bg-blue-600 hover:-translate-y-1
                                   hover:shadow-lg relative overflow-hidden disabled:opacity-50
                                   disabled:cursor-not-allowed">
                        <span class="relative z-10">Send Message</span>
                    </button>
                </div>

                <!-- Feedback -->
                <div id="form-feedback" class="hidden p-4 rounded-lg text-center"></div>
            </form>
        </div>
    </div>
</section>


<script>
    // Set default mode to light mode
    document.documentElement.classList.remove('dark');
    localStorage.setItem('theme', 'light');

    // Scroll Progress Bar
    window.onscroll = function() {
        updateProgressBar();
    };

    function updateProgressBar() {
        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;
        document.getElementById("progressBar").style.width = scrolled + "%";
    }

    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('opacity-100', 'translate-y-0');
            }
        });
    }, observerOptions);

    // Observe elements for animation
    document.addEventListener('DOMContentLoaded', function() {
        const elementsToAnimate = document.querySelectorAll('.contact-card');
        elementsToAnimate.forEach(el => {
            observer.observe(el);
        });
    });

    // Form Validation Functions
    function validateName(name) {
        const nameRegex = /^[A-Za-z\s]{2,}$/;
        return nameRegex.test(name.trim());
    }

    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email.trim());
    }

    function validatePhone(phone) {
        if (phone.trim() === '') return true; // Phone is optional

        // Remove all spaces, parentheses, and dashes for validation
        const cleanPhone = phone.replace(/[\s\-\(\)]/g, '');

        // Format 1: (07) followed by 8 digits
        const format1Regex = /^07\d{8}$/;

        // Format 2: (+93) 7 followed by 8 digits
        const format2Regex = /^\+937\d{8}$/;

        return format1Regex.test(cleanPhone) || format2Regex.test(cleanPhone);
    }

    function validateMessage(message) {
        return message.trim().length >= 10 && message.trim().length <= 500;
    }

    function validateSubject(subject) {
        return subject !== '';
    }

    // Auto-format phone number as user types
    document.getElementById('phone').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');

        // Format for (07) pattern
        if (value.startsWith('07')) {
            if (value.length <= 2) {
                e.target.value = value;
            } else if (value.length <= 10) {
                e.target.value = `(07) ${value.substring(2, 6)} ${value.substring(6, 10)}`.trim();
            } else {
                e.target.value = `(07) ${value.substring(2, 6)} ${value.substring(6, 10)}`;
            }
        }
        // Format for +93 pattern
        else if (value.startsWith('93')) {
            if (value.length <= 3) {
                e.target.value = `+${value}`;
            } else if (value.length <= 12) {
                e.target.value = `+${value.substring(0, 3)} ${value.substring(3, 4)} ${value.substring(4, 8)} ${value.substring(8, 12)}`.trim();
            } else {
                e.target.value = `+${value.substring(0, 3)} ${value.substring(3, 4)} ${value.substring(4, 8)} ${value.substring(8, 12)}`;
            }
        }
        // Handle starting with +
        else if (value.startsWith('+')) {
            value = value.substring(1);
            if (value.startsWith('93')) {
                if (value.length <= 3) {
                    e.target.value = `+${value}`;
                } else if (value.length <= 12) {
                    e.target.value = `+${value.substring(0, 3)} ${value.substring(3, 4)} ${value.substring(4, 8)} ${value.substring(8, 12)}`.trim();
                } else {
                    e.target.value = `+${value.substring(0, 3)} ${value.substring(3, 4)} ${value.substring(4, 8)} ${value.substring(8, 12)}`;
                }
            }
        }

        // Validate the formatted phone number
        const isValid = validatePhone(e.target.value);
        updateFieldValidation(this, 'phone', isValid, 'Please enter a valid phone number in format (07) ******** or +93 7 ********');
    });

    // Update character count for message
    document.getElementById('message').addEventListener('input', function() {
        const count = this.value.length;
        document.getElementById('message-count').textContent = `${count}/500 characters`;

        if (count > 500) {
            this.classList.add('error');
            this.classList.remove('success');
            document.getElementById('message-error').style.display = 'block';
            document.getElementById('message-error').textContent = 'Message must be less than 500 characters';
            document.getElementById('message-success').style.display = 'none';
        } else if (count >= 10) {
            this.classList.add('success');
            this.classList.remove('error');
            document.getElementById('message-error').style.display = 'none';
            document.getElementById('message-success').style.display = 'block';
        } else {
            this.classList.remove('success', 'error');
            document.getElementById('message-error').style.display = 'block';
            document.getElementById('message-success').style.display = 'none';
        }
    });

    // Real-time validation for form fields
    document.getElementById('first-name').addEventListener('input', function() {
        const isValid = validateName(this.value);
        updateFieldValidation(this, 'first-name', isValid, 'First name must be at least 2 characters long and contain only letters');
    });

    document.getElementById('last-name').addEventListener('input', function() {
        const isValid = validateName(this.value);
        updateFieldValidation(this, 'last-name', isValid, 'Last name must be at least 2 characters long and contain only letters');
    });

    document.getElementById('email').addEventListener('input', function() {
        const isValid = validateEmail(this.value);
        updateFieldValidation(this, 'email', isValid, 'Please enter a valid email address');
    });

    document.getElementById('subject').addEventListener('change', function() {
        const isValid = validateSubject(this.value);
        updateFieldValidation(this, 'subject', isValid, 'Please select a subject');
    });

    function updateFieldValidation(field, fieldName, isValid, errorMessage) {
        const errorElement = document.getElementById(`${fieldName}-error`);
        const successElement = document.getElementById(`${fieldName}-success`);

        if (isValid) {
            field.classList.add('success');
            field.classList.remove('error');
            errorElement.style.display = 'none';
            successElement.style.display = 'block';
        } else {
            field.classList.add('error');
            field.classList.remove('success');
            errorElement.style.display = 'block';
            errorElement.textContent = errorMessage;
            successElement.style.display = 'none';
        }
    }

    // Form Submission with Validation
    document.getElementById('messageForm').addEventListener('submit', function(e) {
        e.preventDefault();

        // Get form values
        const firstName = document.getElementById('first-name').value;
        const lastName = document.getElementById('last-name').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const subject = document.getElementById('subject').value;
        const message = document.getElementById('message').value;

        // Validate all fields
        const isFirstNameValid = validateName(firstName);
        const isLastNameValid = validateName(lastName);
        const isEmailValid = validateEmail(email);
        const isPhoneValid = validatePhone(phone);
        const isSubjectValid = validateSubject(subject);
        const isMessageValid = validateMessage(message);

        // Update UI for all fields
        updateFieldValidation(document.getElementById('first-name'), 'first-name', isFirstNameValid, 'First name must be at least 2 characters long and contain only letters');
        updateFieldValidation(document.getElementById('last-name'), 'last-name', isLastNameValid, 'Last name must be at least 2 characters long and contain only letters');
        updateFieldValidation(document.getElementById('email'), 'email', isEmailValid, 'Please enter a valid email address');
        updateFieldValidation(document.getElementById('phone'), 'phone', isPhoneValid, 'Please enter a valid phone number in format (07) 12345678 or +93 7 12345678');
        updateFieldValidation(document.getElementById('subject'), 'subject', isSubjectValid, 'Please select a subject');

        // Check if message is valid
        if (isMessageValid) {
            document.getElementById('message').classList.add('success');
            document.getElementById('message').classList.remove('error');
            document.getElementById('message-error').style.display = 'none';
            document.getElementById('message-success').style.display = 'block';
        } else {
            document.getElementById('message').classList.add('error');
            document.getElementById('message').classList.remove('success');
            document.getElementById('message-error').style.display = 'block';
            document.getElementById('message-success').style.display = 'none';
        }

        // Check if form is valid
        if (isFirstNameValid && isLastNameValid && isEmailValid && isPhoneValid && isSubjectValid && isMessageValid) {
            // Show loading state
            const submitBtn = document.getElementById('submit-btn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Sending...';
            submitBtn.disabled = true;

            // Simulate API call
            setTimeout(() => {
                // Show success message
                const feedbackElement = document.getElementById('form-feedback');
                feedbackElement.className = 'bg-green-100 text-green-800 p-4 rounded-lg text-center';
                feedbackElement.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Thank you for your message! We will get back to you soon.';
                feedbackElement.classList.remove('hidden');

                // Reset form
                this.reset();
                document.getElementById('message-count').textContent = '0/500 characters';

                // Reset all validation states
                document.querySelectorAll('input, select, textarea').forEach(field => {
                    field.classList.remove('success', 'error');
                });
                document.querySelectorAll('.error-message, .success-message').forEach(el => {
                    el.style.display = 'none';
                });

                // Reset button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;

                // Scroll to feedback
                feedbackElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 2000);
        } else {
            // Show error message
            const feedbackElement = document.getElementById('form-feedback');
            feedbackElement.className = 'bg-red-100 text-red-800 p-4 rounded-lg text-center';
            feedbackElement.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i> Please fix the errors above before submitting.';
            feedbackElement.classList.remove('hidden');

            // Scroll to first error
            const firstError = document.querySelector('.error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
        }
    });
</script>
@endsection
