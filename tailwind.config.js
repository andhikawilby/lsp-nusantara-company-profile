/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './app/Views/**/*.php',
    './app/Views/**/*.html',
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          DEFAULT: '#059669',
          light:   '#10b981',
          dark:    '#065f46',
        },
        secondary: {
          DEFAULT: '#0f766e',
          light:   '#14b8a6',
          dark:    '#134e4a',
        },
        accent: '#dc2626',
      },
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
      },
    },
  },
  plugins: [],
};
