/** @type {import('tailwindcss').Config} */
module.exports = {
  darkMode: 'class',
  content: [
    './views/**/*.php',
    './assets/js/**/*.js'
  ],
  theme: {
    extend: {
      colors: {
        noorDeep: '#123D32',
        noorPrimary: '#167D60',
        noorGold: '#C7A45B',
        noorBg: '#F7F6F0',
        noorDark: '#101C18'
      }
    }
  },
  plugins: []
};
