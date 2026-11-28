module.exports = {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                avora: {
                    green: '#3F7D20',
                    leaf: '#5A9E2F',
                    lime: '#C6E03A',
                    paper: '#F6F4FB',
                    ink: '#171A20',
                },
                warung: {
                    forest: '#062B18',
                    green: '#104D2C',
                    lime: '#8CCB35',
                    soft: '#D9EBC5',
                    cream: '#F8F5EC',
                },
            },
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
                display: ['DM Serif Display', 'Georgia', 'serif'],
            },
        },
    },
    plugins: [],
};
