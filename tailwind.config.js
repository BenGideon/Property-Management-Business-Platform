import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

export default {
  content: [
    './resources/views/**/*.blade.php',
    './app/View/Components/**/*.php',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', ...defaultTheme.fontFamily.sans],
      },
      colors: {
        coral: {
          50: '#fff1ed',
          100: '#ffe0d6',
          500: '#f9735b',
          600: '#e2553d',
          700: '#bd3e2a',
        },
        lagoon: {
          50: '#eefdfb',
          100: '#d5f8f4',
          600: '#0d9488',
          700: '#0f766e',
          900: '#134e4a',
        },
      },
    },
  },
  plugins: [forms],
};
