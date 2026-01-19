/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./templates/**/*.twig'],
  theme: {
    extend: {
      colors: {
        tech: {
          50: '#F8FAFC',
          600: '#2563EB',
          700: '#1D4ED8',
          950: '#020617'
        },
        gold: {
          400: '#D4AF37',
          500: '#B8860B'
        }
      },
      fontFamily: {
        serif: ['"Playfair Display"', 'serif'],
        sans: ['"Lato"', 'sans-serif']
      },
    }
  },
  plugins: []
}
