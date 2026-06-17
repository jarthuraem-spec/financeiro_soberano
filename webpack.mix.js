const mix = require('laravel-mix');

mix.js('resources/js/app.js', 'public/js')
    .postCss('resources/css/app.css', 'public/css', [
        require('tailwindcss'),
        require('autoprefixer'),
    ]);

// Em XAMPP com subdirectório, alinha as URLs de assets geradas pelo Mix
// com o caminho real de deploy em localhost/financeiro_soberano/public/
mix.setResourceRoot('/financeiro_soberano/public/');
