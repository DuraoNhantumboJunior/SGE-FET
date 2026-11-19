{{-- Corre no <head>, antes de pintar a página, para não piscar o tema errado.
     Preferência guardada em localStorage('tema'); sem preferência segue o sistema. --}}
<script>
    (function () {
        var media = window.matchMedia('(prefers-color-scheme: dark)');

        function guardado() {
            try { return localStorage.getItem('tema'); } catch (e) { return null; }
        }

        function aplicar(tema) {
            var escuro = tema ? tema === 'dark' : media.matches;
            document.documentElement.classList.toggle('dark', escuro);
        }

        aplicar(guardado());

        media.addEventListener('change', function () {
            if (!guardado()) aplicar(null);
        });

        window.alternarTema = function () {
            var novo = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
            try { localStorage.setItem('tema', novo); } catch (e) {}
            aplicar(novo);
        };
    })();
</script>
