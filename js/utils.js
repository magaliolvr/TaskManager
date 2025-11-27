/**
 * Adiciona uma classe a todos os elementos filhos de uma lista, exceto o último.
 * @param {string} listSelector - Seletor do contêiner da lista (ex: ".task-list")
 * @param {string} itemSelector - Seletor dos itens dentro da lista (ex: ".card")
 * @param {string} className - Classe que será adicionada (ex: "mb-3")
 */
function addClassExceptLast(listSelector, itemSelector, className) {
    const list = document.querySelector(listSelector);
    if (!list) return;

    const items = list.querySelectorAll(itemSelector);
    items.forEach((item, index) => {
        if (index !== items.length - 1) {
            item.classList.add(className);
        }
    });
}
