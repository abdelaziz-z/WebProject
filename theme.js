(function () {
    var root = document.documentElement;

    function getCookie(name) {
        var m = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
        return m ? decodeURIComponent(m[1]) : null;
    }

    function setTheme(t) {
        root.setAttribute('data-bs-theme', t);
        document.cookie = 'theme=' + t + '; path=/; max-age=31536000; SameSite=Lax';
        paintAll();
    }

    function paintAll() {
        var dark = root.getAttribute('data-bs-theme') === 'dark';
        document.querySelectorAll('[data-theme-toggle]').forEach(function (b) {
            b.textContent = dark ? '☀️ Light' : '🌙 Dark';
        });
    }

    // runs in <head>, so the page never flashes white first
    var saved = getCookie('theme');
    root.setAttribute('data-bs-theme',
        saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));

    document.addEventListener('DOMContentLoaded', function () {
        // no navbar button on this page? add a floating one
        if (!document.querySelector('[data-theme-toggle]')) {
            var f = document.createElement('button');
            f.type = 'button';
            f.className = 'btn btn-secondary shadow';
            f.setAttribute('data-theme-toggle', '');
            f.style.cssText = 'position:fixed;bottom:1rem;right:1rem;z-index:1050;';
