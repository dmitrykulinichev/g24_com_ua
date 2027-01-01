/** @type {import('tailwindcss').Config} */
module.exports = {
  // Темна тема — клас .dark на <html> (views/layout): блог — власні dark:-класи, решта сторінок — .theme-auto (app.css)
  darkMode: 'class',
  content: [
    "./views/**/*.blade.php",
    "./app/Services/MarkdownService.php", // Там є HTML для скріншотів
    "./app/Controllers/**/*.php", // Іконки розділів «Можливостей» (FeaturesController::ICONS)
    "./app/Blog/**/*.php", // Кольори рубрик блогу (BlogCategory::style)
    "./content/**/*.md" // Якщо в маркдауні є класи
  ],
  theme: {
    extend: {
      colors: {
        primary: '#2563eb', // blue-600
        secondary: '#1e293b', // slate-800
        accent: '#10b981', // emerald-500
      },
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
      }
    },
  },
  plugins: [],
}