@extends('layouts.app')

@section('content')
<div class="container">
    <h1>История игр</h1>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Пользователь</th>
                <th>Игра</th>
                <th>Ставка</th>
                <th>Выигрыш</th>
                <th>Результат</th>
                <th>Дата</th>
            </tr>
        </thead>
        <tbody>
            @foreach($history as $game)
            <tr>
                <td>{{ $game->id }}</td>
                <td>{{ $game->user->username ?? 'Unknown' }}</td>
                <td>{{ $game->game_type }}</td>
                <td>{{ $game->bet_amount }}</td>
                <td>{{ $game->win_amount }}</td>
                <td>
                    @if($game->result == 'win')
                        <span class="text-success">Победа</span>
                    @elseif($game->result == 'lose')
                        <span class="text-danger">Проигрыш</span>
                    @else
                        <span class="text-warning">{{ $game->result }}</span>
                    @endif
                </td>
                <td>{{ $game->created_at->format('d.m.Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    {{ $history->links() }}
</div>
@endsection
