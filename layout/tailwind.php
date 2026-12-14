<?php /* Tailwind CSS (CDN) + tema warna MindSpace + kelas komponen. Di-include di <head> semua halaman kecuali beranda. */ ?>
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    brand: { DEFAULT: '#456B5A', dark: '#263B32' },
                    accent: '#8BAE9A',
                    paper: '#F7F5EF',
                    ink: '#263B32',
                    muted: '#5f7268',
                    line: { DEFAULT: '#e4e5da', strong: '#d3d8cc' },
                    ok: '#5f9a78', warn: '#d9a24b', bad: '#c9675f', neutral: '#6a7a71',
                },
                fontFamily: {
                    sans: ['Inter', 'system-ui', 'sans-serif'],
                    display: ['Plus Jakarta Sans', 'Inter', 'system-ui', 'sans-serif'],
                    ui: ['DM Sans', 'Inter', 'system-ui', 'sans-serif'],
                },
                borderRadius: { DEFAULT: '4px' },
            },
        },
    };
</script>
<style type="text/tailwindcss">
    @layer components {
        /* kartu & judul */
        .kartu  { @apply bg-white border border-line rounded p-6; }
        .judul  { @apply font-display text-2xl font-semibold tracking-tight text-brand-dark; }

        /* tombol: warna lain cukup ditambah bg-bad / bg-warn / bg-neutral / bg-accent */
        .tombol { @apply inline-flex items-center gap-1.5 rounded bg-brand px-3.5 py-1.5 font-ui text-sm font-medium text-white cursor-pointer hover:brightness-90; }
        .tombol svg, .ikon svg { @apply h-[1.1em] w-[1.1em] shrink-0; }

        /* form */
        .label   { @apply block mb-1.5 text-sm font-medium; }
        .input   { @apply w-full rounded-lg border border-line-strong bg-white px-4 py-2.5 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/30; }
        .bantuan { @apply mt-1 text-xs text-muted; }

        /* pesan */
        .alert       { @apply rounded px-4 py-3 mb-4 text-sm; }
        .alert-ok    { @apply bg-[#e4f5ec] text-[#276749]; }
        .alert-error { @apply bg-[#fdeceb] text-[#9b2c2c]; }

        /* tabel */
        .tabel { @apply w-full border-separate border-spacing-0 bg-white border border-line-strong rounded overflow-hidden text-sm; }
        .tabel th { @apply bg-brand text-white p-3.5 text-left font-medium; }
        .tabel td { @apply p-3.5 align-top border-b border-line; }
        .tabel tbody tr:nth-child(even) { @apply bg-[#f4f3ec]; }

        /* label status janji */
        .badge { @apply inline-block rounded px-2.5 py-0.5 text-xs font-medium; }
        .badge-dijadwalkan { @apply bg-[#e3effa] text-[#2b6cb0]; }
        .badge-berlangsung { @apply bg-[#fdf3de] text-[#975a16]; }
        .badge-selesai     { @apply bg-[#e4f5ec] text-[#276749]; }

        /* kartu angka di dashboard */
        .kartu-angka { @apply flex items-center justify-between gap-4 px-6 py-5 bg-white border-[3px] border-brand rounded; }
    }
</style>
