/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'primary': '#FF7E26',
        'dark': '#cc641e',
        'text': '#ffffff',
      }
    },
  },
  plugins: [],
}

