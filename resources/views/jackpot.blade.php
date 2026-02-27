<div class="jackpot-container">
    <div class="jackpot-header">
        <h2>🎰 Джекпот Рулетка</h2>
        <div class="jackpot-price">{{ formatNumber(game.price) }} ₽</div>
    </div>

    <div class="jackpot-visual" id="jackpotCanvas"></div>

    <div class="jackpot-bets">
        <div class="bets-list">
            @foreach($game->bets as $bet)
            <div class="bet-item">
                <img src="{{ $bet->user_data['avatar'] ?? '/default-avatar.png' }}">
                <span>{{ $bet->user_data['username'] }}</span>
                <span>{{ $bet->amount }} ₽</span>
                <span>{{ $bet->chance }}%</span>
            </div>
            @endforeach
        </div>
    </div>

    <div class="jackpot-controls">
        <input type="number" id="betAmount" min="1" step="1" placeholder="Сумма ставки">
        <button onclick="placeBet()">Сделать ставку</button>
    </div>
</div>
