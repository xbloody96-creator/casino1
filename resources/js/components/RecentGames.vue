<template>
    <div class="recent-games-section">
        <h3>Прошедшие игры</h3>
        <table class="games-history-table">
            <thead>
                <tr>
                    <th>Игра</th>
                    <th>Игрок</th>
                    <th>Ставка</th>
                    <th>Коэффициент</th>
                    <th>Результат</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="game in games" :key="game.id">
                    <td>{{ game.game_type }}</td>
                    <td>{{ game.user ? game.user.username : 'Аноним' }}</td>
                    <td>{{ formatNumber(game.bet_amount) }} ₽</td>
                    <td>{{ game.win_amount > 0 ? (game.win_amount / game.bet_amount).toFixed(2) + 'x' : '0x' }}</td>
                    <td :class="getResultClass(game.result)">
                        {{ getResultText(game.result) }}
                    </td>
                </tr>
                <tr v-if="games.length === 0">
                    <td colspan="5" class="text-center">Загрузка истории...</td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script>
export default {
    data() {
        return {
            games: []
        }
    },
    mounted() {
        this.loadGames();
    },
    methods: {
        loadGames() {
            fetch('/api/recent-games')
                .then(response => response.json())
                .then(data => {
                    this.games = data;
                })
                .catch(error => {
                    console.error('Ошибка загрузки истории:', error);
                });
        },
        formatNumber(num) {
            return new Intl.NumberFormat('ru-RU', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(num);
        },
        getResultClass(result) {
            return {
                'text-success': result === 'win',
                'text-danger': result === 'lose',
                'text-warning': result === 'draw'
            };
        },
        getResultText(result) {
            const texts = {
                'win': 'Выигрыш',
                'lose': 'Проигрыш',
                'draw': 'Ничья'
            };
            return texts[result] || result;
        }
    }
}
</script>

<style scoped>
.recent-games-section {
    max-width: 1200px;
    margin: 30px auto;
    padding: 20px;
    background: #f9f9f9;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.games-history-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
.games-history-table th {
    background: #4a90e2;
    color: white;
    padding: 12px;
    text-align: left;
    font-weight: 500;
}
.games-history-table td {
    padding: 10px 12px;
    border-bottom: 1px solid #ddd;
}
.games-history-table tr:hover {
    background: #f5f5f5;
}
.text-success { color: #28a745; font-weight: 500; }
.text-danger { color: #dc3545; font-weight: 500; }
.text-warning { color: #ffc107; font-weight: 500; }
</style>
