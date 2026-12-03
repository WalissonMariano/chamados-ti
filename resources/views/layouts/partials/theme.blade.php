<script>
    (function () {
        var storageKey = 'chamados-theme';

        function resolveTheme(value) {
            return value === 'dark' ? 'dark' : 'light';
        }

        function applyTheme(theme, animate) {
            var root = document.documentElement;
            var nextTheme = resolveTheme(theme);

            if (animate) {
                root.classList.add('theme-transition');
                void root.offsetWidth;
                window.setTimeout(function () {
                    root.classList.remove('theme-transition');
                }, 450);
            }

            root.setAttribute('data-theme', nextTheme);
        }

        applyTheme(localStorage.getItem(storageKey), false);

        window.addEventListener('storage', function (event) {
            if (event.key === storageKey) {
                applyTheme(event.newValue, true);
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
                button.addEventListener('click', function () {
                    var nextTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                    localStorage.setItem(storageKey, nextTheme);
                    applyTheme(nextTheme, true);

                    var frame = document.getElementById('content-frame');
                    if (frame && frame.contentWindow) {
                        frame.contentWindow.postMessage({ type: 'chamados-theme', theme: nextTheme }, window.location.origin);
                    }
                });
            });
        });

        window.addEventListener('message', function (event) {
            if (event.origin !== window.location.origin || !event.data || event.data.type !== 'chamados-theme') {
                return;
            }

            applyTheme(event.data.theme, true);
        });
    })();
</script>
