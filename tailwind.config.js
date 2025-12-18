import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                black_bg: {
                    DEFAULT: '#060A09',
                },
                white: { 
                    DEFAULT: '#ffffff', 
                    100: '#333333', 200: '#666666', 300: '#999999', 
                    400: '#cccccc', 500: '#ffffff', 600: '#ffffff', 
                    700: '#ffffff', 800: '#ffffff', 900: '#ffffff' 
                }, 
                ink_black: { 
                    DEFAULT: '#00171f', 
                    100: '#000506', 200: '#00090c', 300: '#000e12', 
                    400: '#001218', 500: '#00171f', 600: '#005f7e', 
                    700: '#00a7de', 800: '#3fcfff', 900: '#9fe7ff' 
                }, 
                deep_space_blue: { 
                    DEFAULT: '#003459', 
                    100: '#000a11', 200: '#001423', 300: '#001e34', 
                    400: '#002845', 500: '#003459', 600: '#0064ab', 
                    700: '#0195ff', 800: '#56b8ff', 900: '#aadcff' 
                }, 
                cerulean: { 
                    DEFAULT: '#007ea7', 
                    100: '#001922', 200: '#003243', 300: '#004c65', 
                    400: '#006587', 500: '#007ea7', 600: '#00b1ed', 
                    700: '#32ccff', 800: '#76ddff', 900: '#bbeeff' 
                }, 
                fresh_sky: { 
                    DEFAULT: '#00a8e8', 
                    100: '#00212e', 200: '#00425c', 300: '#00638a', 
                    400: '#0084b8', 500: '#00a8e8', 600: '#1fbfff', 
                    700: '#57cfff', 800: '#8fdfff', 900: '#c7efff' 
                }
            },
            fontFamily: {
                sans: ['Space Mono', 'monospace'],
            },
        },
    },
    plugins: [],
};
