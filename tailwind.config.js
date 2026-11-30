/** @type {import('tailwindcss').Config} */
export default {
  content: ['./resources/views/**/*.blade.php', './resources/js/**/*.{ts,tsx}'],
  theme: {
    extend: {
      colors: {
        navy: { DEFAULT: '#06265B', 900: '#041A40', 800: '#06265B', 700: '#0B3375' },
        royal: { DEFAULT: '#0757B8', 600: '#0757B8', 500: '#1E6FD0' },
        gold: { DEFAULT: '#F4A900', 600: '#D99600', 400: '#FFC233' },
        sky: { soft: '#EAF3FF' },
      },
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
      },
      boxShadow: {
        card: '0 10px 30px -12px rgba(6, 38, 91, 0.18)',
        lift: '0 22px 45px -18px rgba(6, 38, 91, 0.35)',
      },
      keyframes: {
        fly: {
          '0%': { transform: 'translate(-30px, 12px) rotate(-6deg)' },
          '50%': { transform: 'translate(10px, -6px) rotate(-6deg)' },
          '100%': { transform: 'translate(-30px, 12px) rotate(-6deg)' },
        },
        fadeUp: {
          '0%': { opacity: '0', transform: 'translateY(24px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
      },
      animation: {
        fly: 'fly 9s ease-in-out infinite',
        fadeUp: 'fadeUp .8s cubic-bezier(.2,.7,.2,1) both',
      },
    },
  },
  plugins: [],
};
