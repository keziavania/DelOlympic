<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                    display: ['Poppins', 'sans-serif'],
                },
                colors: {
                    brand: {
                        navy: '#071952',
                        navyDark: '#05113A',
                        navyLight: '#102B78',
                        cream: '#EFE3CA',
                        creamSoft: '#FAF6EE',
                        creamBg: '#FAF8F3',
                        teal: '#56B6C6',
                        tealHover: '#42A2B2',
                        aqua: '#8ACBD0',
                        aquaSoft: '#EBF6F7',
                    },
                    del: {
                        50: '#EEF7F8',
                        100: '#D9EFF2',
                        200: '#8ACBD0',
                        300: '#6EC1CB',
                        400: '#56B6C6',
                        500: '#2A7F9E',
                        600: '#071952',
                        700: '#05113A',
                        800: '#071952',
                        900: '#040D2E',
                        primary: '#071952',
                        dark: '#05113A',
                    },
                    blue: {
                        50: '#EEF7F8',
                        100: '#D9EFF2',
                        200: '#8ACBD0',
                        300: '#6EC1CB',
                        400: '#56B6C6',
                        500: '#2A7F9E',
                        600: '#071952',
                        700: '#05113A',
                        800: '#071952',
                        900: '#040D2E',
                        950: '#03081F',
                    },
                    indigo: {
                        50: '#EEF7F8',
                        100: '#D9EFF2',
                        200: '#8ACBD0',
                        300: '#6EC1CB',
                        400: '#56B6C6',
                        500: '#2A7F9E',
                        600: '#071952',
                        700: '#05113A',
                        800: '#071952',
                        900: '#040D2E',
                        950: '#03081F',
                    },
                },
                animation: {
                    'fade-in-up': 'fadeInUp 0.35s ease-out forwards',
                },
                keyframes: {
                    fadeInUp: {
                        '0%': { opacity: '0', transform: 'translateY(12px)' },
                        '100%': { opacity: '1', transform: 'translateY(0)' },
                    },
                },
            },
        },
    };
</script>
<style>
    body {
        font-family: 'Inter', sans-serif;
    }
    h1, h2, h3, h4, h5, .font-display {
        font-family: 'Poppins', sans-serif;
    }
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    ::-webkit-scrollbar-track {
        background: #FAF6EE;
    }
    ::-webkit-scrollbar-thumb {
        background: #8ACBD0;
        border-radius: 4px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #071952;
    }
    .input-field:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(86, 182, 198, 0.28);
    }
    .btn-loading {
        pointer-events: none;
        opacity: 0.8;
    }
</style>
