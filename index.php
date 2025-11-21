<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Zoo Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <?php include('view/navbar.php'); ?>
        <h1>Dashboard do Zoológico</h1>
        <p>Visão geral e estatísticas de gestão.</p>

        <div id="stats-container" class="dashboard-grid">
            <h3>Carregando estatísticas...</h3>
        </div>
        
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', fetchStats);

        function fetchStats() {
            const container = document.getElementById('stats-container');
            container.innerHTML = '<h3>Carregando estatísticas...</h3>'; 

            fetch('api/animais.php?tipo=stats')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Erro ao buscar dados: ' + response.statusText);
                    }
                    return response.json();
                })
                .then(data => {
                    container.innerHTML = ''; 

                    const cardTotalAnimais = createStatCard(
                        'Total de Animais', 
                        data.total_animais, 
                        'var(--primary-color)'
                    );
                    container.appendChild(cardTotalAnimais);

                    const cardTotalEspecies = createStatCard(
                        'Espécies Únicas', 
                        data.total_especies, 
                        'var(--accent-color)'
                    );
                    container.appendChild(cardTotalEspecies);

                    const cardHabitat = createHabitatCard(data.habitat_counts);
                    container.appendChild(cardHabitat);

                })
                .catch(error => {
                    container.innerHTML = `<h3 style="color:red;">Falha ao carregar estatísticas: ${error.message}</h3>`;
                });
        }

        function createStatCard(title, value, color) {
            const card = document.createElement('div');
            card.className = 'dashboard-card';
            card.style.borderLeftColor = color;
            card.innerHTML = `
                <h3>${title}</h3>
                <p class="data-value" style="color:${color}">${value}</p>
            `;
            return card;
        }

        function createHabitatCard(habitatCounts) {
            const card = document.createElement('div');
            card.className = 'dashboard-card';
            card.style.borderLeftColor = 'var(--danger-color)'; 
            
            let listHTML = '<ul>';
            if (habitatCounts.length > 0) {
                habitatCounts.forEach(item => {
                    listHTML += `<li>${item.habitat}<span>${item.total}</span></li>`;
                });
            } else {
                listHTML += '<li>Nenhum dado de habitat encontrado.</li>';
            }
            listHTML += '</ul>';

            card.innerHTML = `
                <h3>Animais por Habitat</h3>
                ${listHTML}
            `;
            return card;
        }
    </script>
</body>
</html>