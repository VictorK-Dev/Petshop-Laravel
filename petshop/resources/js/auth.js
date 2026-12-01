
/* Alternância entre os tipos de autenticação */

document.addEventListener('DOMContentLoaded', function () {
    const grupos = document.querySelectorAll('[data-role-tabs]');

    grupos.forEach(function (grupo) {
        const abas = [...grupo.querySelectorAll('[data-role-tab]')];

        if (!abas.length) return;

        // selector: altera apenas a seleção visual.
        // panels: alterna também os painéis.
        const modo = grupo.dataset.roleMode || 'panels';

        function selectRole(role, focus = false) {
            abas.forEach(function (aba) {
                const active = aba.dataset.roleTab === role;

                // Atualiza o estado visual e acessível
                aba.setAttribute('aria-selected', String(active));
                aba.classList.toggle('active', active);
                aba.tabIndex = active ? 0 : -1;

                // No modo panels, controla a visibilidade dos painéis
                if (modo === 'panels') {
                    const panel = document.getElementById(
                        aba.getAttribute('aria-controls')
                    );

                    if (panel) {
                        panel.hidden = !active;
                    }
                }

                if (active && focus) {
                    aba.focus();
                }
            });

            // Dispara um evento para scripts específicos da página
            grupo.dispatchEvent(new CustomEvent('rolechange', {
                detail: { role: role }
            }));
        }

        // Clique nas abas
        abas.forEach(function (aba, index) {
            aba.addEventListener('click', function () {
                selectRole(aba.dataset.roleTab);
            });

            // Navegação pelo teclado
            aba.addEventListener('keydown', function (event) {
                let novoIndice = index;

                if (event.key === 'ArrowRight') {
                    novoIndice = (index + 1) % abas.length;
                } else if (event.key === 'ArrowLeft') {
                    novoIndice = (index - 1 + abas.length) % abas.length;
                } else if (event.key === 'Home') {
                    novoIndice = 0;
                } else if (event.key === 'End') {
                    novoIndice = abas.length - 1;
                } else {
                    return;
                }

                event.preventDefault();

                selectRole(abas[novoIndice].dataset.roleTab, true);
            });
        });

        // Seleção inicial
        const initialRole = grupo.dataset.initialRole;
        const roleValido = abas.some(
            aba => aba.dataset.roleTab === initialRole
        );

        selectRole(roleValido ? initialRole : abas[0].dataset.roleTab);
    });
});
