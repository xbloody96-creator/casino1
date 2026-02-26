<!-- БЛОК ПРОШЕДШИХ ИГР -->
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
            @forelse($recentGames as $game)
            <tr>
                <td>{{ $game->game_type }}</td>
                <td>{{ $game->user->username ?? 'Аноним' }}</td>
                <td>{{ number_format($game->bet_amount, 2) }} ₽</td>
                <td>
                    @if($game->win_amount > 0)
                        {{ round(($game->win_amount / $game->bet_amount), 2) }}x
                    @else
                        0x
                    @endif
                </td>
                <td class="{{ $game->result == 'win' ? 'text-success' : ($game->result == 'lose' ? 'text-danger' : 'text-warning') }}">
                    @if($game->result == 'win')
                        Выигрыш
                    @elseif($game->result == 'lose')
                        Проигрыш
                    @else
                        Ничья
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">История игр пуста</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<!-- КОНЕЦ БЛОКА ПРОШЕДШИХ ИГР -->
