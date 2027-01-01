/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
  ],
  // Migration settings: remove these three lines at the end of the task
  corePlugins: {
    preflight: false,
    container: false,
    visibility: false,
  },
  theme: {
    extend: {},
  },
  plugins: [],
};