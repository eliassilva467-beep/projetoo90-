function scrollContent(direction) {
    // Referencia o elemento que tem a barra de scroll horizontal
    const itemList = document.getElementById('item-list'); 
    
    // Define a quantidade de rolagem (pode ajustar este valor)
    const scrollAmount = 300; 

    if (direction === 'right') {
        itemList.scrollBy({ 
            left: scrollAmount, 
            behavior: 'smooth' // Rola de forma animada
        });
    } else if (direction === 'left') {
        // Para ir para a esquerda, usamos o valor negativo
        itemList.scrollBy({ 
            left: -scrollAmount, 
            behavior: 'smooth' 
        });
    }
}


// CODIGO PARA USAR NA BARRA DE PESQUISAR //

document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM carregado');
    const searchInput = document.getElementById('search');
    console.log('Input de busca:', searchInput);
    if (!searchInput) {
        console.log('Input de busca não encontrado');
        return;
    }

    searchInput.addEventListener('input', (event) => {
        console.log('Evento de input disparado');
        const value = formatString(event.target.value);
        
        // Seleciona todos os cards de item e o novo elemento de mensagem
        const items = document.querySelectorAll('.item-card:not(.no-results-card)');
        const noResultsMessage = document.getElementById('no-results-message');
        
        if (!noResultsMessage) return;

        let hasResults = false;

        // 1. Esconde a mensagem de "Não Localizado" por padrão
        noResultsMessage.style.display = 'none';

        // 2. Itera sobre os cards de evento para verificar a pesquisa
        items.forEach(item => {
            const itemText = formatString(item.textContent);
            const dataText = item.querySelector('.item-data')?.textContent || '';
            const titleText = item.querySelector('.item-title')?.textContent || '';
            const localText = item.querySelector('.item-local')?.textContent || '';
            
            const searchableText = formatString(dataText + ' ' + titleText + ' ' + localText);
            
            if (searchableText.includes(value)) {
                item.style.display = 'flex'; // Mostra o item se corresponder
                hasResults = true;
            } else {
                item.style.display = 'none'; // Esconde o item se não corresponder
            }
        });
        
        // 3. Verifica se encontrou resultados
        if (!hasResults && value.length > 0) {
            noResultsMessage.style.display = 'flex'; // Mostra a caixa de "Não Localizado"
        }
    });
});

function formatString(value) {
    if (!value) return '';
    return value.toLowerCase().trim()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '');
}

// Código para scroll suave
document.addEventListener('DOMContentLoaded', function() {
    const menuLinks = document.querySelectorAll('.nav-scroll');
    menuLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start',
                    duration: 1000
                });
            }
        });
    });
});
