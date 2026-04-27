const mix = require('laravel-mix')
const tailwindcss = require('tailwindcss')

mix
   .js('resources/js/app.js', 'js')
   .js('resources/js/pages/panel/dashboard.js', 'js/panel')
   .js('resources/js/pages/panel/customer.js', 'js/panel')
   .js('resources/js/pages/panel/settings.js', 'js/panel')
   .js('resources/js/pages/auth/auth.js', 'js/auth')
   .js('resources/js/pages/auth/login.js', 'js/auth')
   .js('resources/js/pages/auth/registration.js', 'js/auth')
   .js('resources/js/pages/auth/forgot-password.js', 'js/auth')
   .js('resources/js/pages/auth/reset-password.js', 'js/auth')
   .sass('resources/sass/style.scss', 'css')
   .options({
       processCssUrls: false,
       postCss: [tailwindcss('./tailwind.config.js')]
   })
   .setPublicPath('public/dist')
   // .browserSync()


if (mix.inProduction()) { //для продакшена
    mix.minify('public/dist/css/style.css');
}
