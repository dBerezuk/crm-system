/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
      "./resources/views/**/*.blade.php",
      "./resources/sass/**/*.scss",
      "./resources/js/**/*.js",
      "./resources/**/*.vue",
  ],
  theme: {
    extend: {
        colors: {
          'accent': '#16c6cb'
        },
        borderWidth: {
            '1': '1px',
        },
        animation: {
          'scale': 'scale 2.3s infinite'
        },
        keyframes: {
          'scale': {
            '0%': {
              'transform': 'scale(1)', 
              'opacity': '1', 
            },
            '60%': {
              'transform': 'scale(0.97)', 
              'opacity': '0.57', 
            },
            '100%': {
              'transform': 'scale(1)', 
              'opacity': '1', 
            }
          }
        }
    },
  },
  plugins: [
      require('autoprefixer')
  ],
}

