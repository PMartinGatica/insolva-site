/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        // Colores primarios del logo INSOLVA
        'insolva-green': '#6DBB6F',
        'insolva-turquoise': '#27B4C2',
        'insolva-dark-blue': '#0B2B4A',
        
        // Colores secundarios
        'insolva-medium-blue': '#4AA3C0',
        'insolva-light-green': '#A4D29C',
        
        // Colores de apoyo
        'insolva-white': '#FFFFFF',
        'insolva-gray': '#6B7280',
        'insolva-light-gray': '#F3F4F6',
      },
      fontFamily: {
        'heading': ['Inter', 'Poppins', 'sans-serif'],
        'body': ['Open Sans', 'Source Sans Pro', 'sans-serif'],
      },
    },
  },
  plugins: [],
}
