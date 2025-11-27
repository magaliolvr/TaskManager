<?php
/**
 * Renderiza qualquer componente ou template.
 *
 * @param string $name Nome do arquivo do componente dentro de /components
 * @param array $props Propriedades que serão usadas pelo componente
 */
function component($name, $props = [])
{
    $componentFile = __DIR__ . "/components/$name.php";

    if (!file_exists($componentFile)) {
        echo "<!-- Componente $name não encontrado -->";
        return;
    }

    // Cria variáveis para templates simples
    extract($props);

    // Inclui o template
    include $componentFile;
}

