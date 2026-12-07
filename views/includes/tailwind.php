<?php /* Tailwind CSS (Play CDN) + tema MindSpace. Dipakai header.php dan halaman auth. Pengganti assets/style.css. */ ?>
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    brand: { DEFAULT: '#456B5A', dark: '#263B32' },
                    accent: '#8BAE9A',
                    paper: '#F7F5EF',          // latar halaman
                    ink: '#263B32',            // warna teks utama
                    muted: '#5f7268',
                    line: { DEFAULT: '#e4e5da', strong: '#d3d8cc' },
                    ok: '#5f9a78', warn: '#d9a24b', bad: '#c9675f', neutral: '#6a7a71',
                    hp: { green: '#456B5A', sage: '#8BAE9A', cream: '#F7F5EF', dark: '#263B32', muted: '#718076' },
                },
                fontFamily: {
                    sans: ['Inter', 'system-ui', 'sans-serif'],
                    display: ['Plus Jakarta Sans', 'Inter', 'system-ui', 'sans-serif'],
                    jakarta: ['Plus Jakarta Sans', 'sans-serif'],
                    ui: ['DM Sans', 'Inter', 'system-ui', 'sans-serif'],
                },
                borderRadius: { DEFAULT: '4px' },   // satu nilai radius untuk seluruh aplikasi
            },
        },
    };
</script>
