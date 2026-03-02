/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './resources/views/**/*.blade.php',
    './app/View/**/*.php',
  ],
  theme: {
    extend: {
      colors: {
        'prize-bg': '#0a0a1a',
        'prize-surface': '#111127',
        'prize-card': '#1a1a3e',
        'prize-text': '#e2e8f0',
        'prize-muted': '#94a3b8',
        'prize-accent': '#6366f1',
        'prize-accent-light': '#818cf8',
        'prize-success': '#22c55e',
        'prize-hot': '#ef4444',
        'prize-gold': '#eab308',
      },
    },
  },
  plugins: [],
}
