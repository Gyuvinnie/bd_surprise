/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './app/**/*.{js,vue,ts}',
    './components/**/*.{js,vue,ts}',
    './composables/**/*.{js,ts}',
    './layouts/**/*.vue',
    './pages/**/*.vue',
    './plugins/**/*.{js,ts}',
  ],
  theme: {
    extend: {
      colors: {
        cream:      '#f5efe6',
        parchment:  '#ede0cc',
        sepia:      '#c9a96e',
        'sepia-dark': '#8b6914',
        brown:      '#5c3d1e',
        espresso:   '#2c1810',
        rose:       '#c17b6f',
        sage:       '#7a8c6e',
        gold:       '#d4a853',
        'gold-light': '#f0d080',
      },
      fontFamily: {
        display: ['"Playfair Display"', 'Georgia', 'serif'],
        body:    ['"Cormorant Garamond"', 'Georgia', 'serif'],
        script:  ['"Petit Formal Script"', 'cursive'],
      },
      animation: {
        'fade-up':    'fadeUp 0.6s ease forwards',
        'fade-in':    'fadeIn 0.8s ease forwards',
        'spin-slow':  'spin 8s linear infinite',
        'bounce-slow':'bounce 3s ease infinite',
      },
      keyframes: {
        fadeUp: {
          from: { opacity: '0', transform: 'translateY(20px)' },
          to:   { opacity: '1', transform: 'translateY(0)' },
        },
        fadeIn: {
          from: { opacity: '0' },
          to:   { opacity: '1' },
        },
      },
    },
  },
  plugins: [],
}