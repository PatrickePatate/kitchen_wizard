{{-- Runs before the first paint: the page never flashes in the wrong theme. --}}
<script>
    window.applyTheme = () => {
        let theme = 'auto';
        try { theme = localStorage.getItem('theme') ?? 'auto'; } catch (e) {}
        const dark = theme === 'dark' || (theme === 'auto' && matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.dataset.theme = dark ? 'dark' : 'light';
        return theme;
    };
    applyTheme();
    matchMedia('(prefers-color-scheme: dark)').addEventListener('change', applyTheme);
</script>
