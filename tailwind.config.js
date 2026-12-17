/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        "./resources/views/**/*.blade.php",
        "./resources/js/**/*.js",
        "./resources/css/**/*.css",
        "./storage/framework/views/*.php",
    ],
    theme: {
        extend: {
            colors: {
                primary: '#2c3e50',
                secondary: '#3498db',
                accent: '#e74c3c',
                light: '#f8f9fa',
                dark: '#1a252f',
            },
            fontFamily: {
                'sans': ['Poppins', 'sans-serif'],
                'serif': ['Playfair Display', 'serif'],
            },
            animation: {
                'float': 'float 15s infinite linear',
                'fade-up': 'fadeUp 1s forwards',
                'shake': 'shake 0.5s ease-in-out',
            },
            keyframes: {
                float: {
                    '0%': { transform: 'translateY(0) rotate(0deg)' },
                    '50%': { transform: 'translateY(-20px) rotate(180deg)' },
                    '100%': { transform: 'translateY(0) rotate(360deg)' },
                },
                fadeUp: {
                    'from': { opacity: '0', transform: 'translateY(30px)' },
                    'to': { opacity: '1', transform: 'translateY(0)' },
                },
                shake: {
                    '0%, 100%': { transform: 'translateX(0)' },
                    '25%': { transform: 'translateX(-5px)' },
                    '75%': { transform: 'translateX(5px)' },
                }
            }
        },
    },
    plugins: [],
}
