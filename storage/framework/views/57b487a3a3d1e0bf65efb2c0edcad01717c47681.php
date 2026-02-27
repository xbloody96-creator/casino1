<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=Edge,chrome=1" />
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
        <link rel="shortcut icon" href="/assets/image/logo.png?v=6">
        <title><?php echo e($settings->title); ?></title>
        <meta name="description" content="<?php echo e($settings->description); ?>">
        <meta name="keywords" content="<?php echo e($settings->keywords); ?>">
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@300;400;500;600&display=swap" rel="stylesheet">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdn.jsdelivr.net/fingerprintjs2/1/fingerprint2.min.js"></script>
        <style>
            /* Стили для профиля - АДАПТИВНЫЕ */
            .profile-modal {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.8);
                display: none;
                justify-content: center;
                align-items: center;
                z-index: 20000;
                padding: 10px;
                box-sizing: border-box;
            }

            .profile-modal.show {
                display: flex;
            }

            .profile-content {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border-radius: 20px;
                padding: clamp(15px, 4vw, 30px);
                width: min(500px, 95%);
                max-height: 90vh;
                overflow-y: auto;
                color: white;
                position: relative;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                margin: auto;
            }
         
               .profile-id {
    font-size: 14px;
    opacity: 0.8;
    margin-top: 5px;
    text-align: center;
    color: #ffd700;
    font-weight: bold;
}

            .profile-close {
                position: absolute;
                top: clamp(10px, 3vw, 15px);
                right: clamp(10px, 3vw, 15px);
                font-size: clamp(20px, 5vw, 24px);
                cursor: pointer;
                color: white;
                opacity: 0.8;
                transition: opacity 0.2s;
                width: 30px;
                height: 30px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: rgba(0,0,0,0.2);
                border-radius: 50%;
            }

            .profile-close:hover {
                opacity: 1;
                background: rgba(0,0,0,0.3);
            }

            .profile-header {
                text-align: center;
                margin-bottom: clamp(15px, 4vw, 30px);
            }

            .profile-avatar-container {
                position: relative;
                width: clamp(100px, 25vw, 120px);
                height: clamp(100px, 25vw, 120px);
                margin: 0 auto 15px;
                cursor: pointer;
            }

            .profile-avatar {
                width: 100%;
                height: 100%;
                border-radius: 50%;
                background: linear-gradient(135deg, #ffd700 0%, #ffa500 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: clamp(30px, 8vw, 48px);
                font-weight: bold;
                color: white;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                object-fit: cover;
            }

            .profile-avatar-edit {
                position: absolute;
                bottom: 0;
                right: 0;
                background: #4caf50;
                width: clamp(25px, 8vw, 35px);
                height: clamp(25px, 8vw, 35px);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                border: 2px solid white;
                font-size: clamp(12px, 4vw, 18px);
                cursor: pointer;
                transition: all 0.2s;
            }

            .profile-avatar-edit:hover {
                transform: scale(1.1);
                background: #45a049;
            }

            .profile-username-container {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: clamp(5px, 2vw, 10px);
                margin-bottom: 5px;
                flex-wrap: wrap;
            }

            .profile-username {
                font-size: clamp(18px, 5vw, 24px);
                font-weight: bold;
                word-break: break-word;
            }

            .edit-username-btn {
                background: none;
                border: none;
                color: #ffd700;
                font-size: clamp(14px, 4vw, 18px);
                cursor: pointer;
                padding: 5px;
                border-radius: 5px;
                transition: all 0.2s;
            }

            .edit-username-btn:hover {
                background: rgba(255,255,255,0.1);
                transform: scale(1.1);
            }

            .username-edit-form {
                display: none;
                margin-top: 10px;
            }

            .username-edit-form.show {
                display: block;
            }

            .username-input {
                width: 100%;
                padding: clamp(8px, 2vw, 10px);
                border: 2px solid #ffd700;
                border-radius: 10px;
                background: rgba(255,255,255,0.1);
                color: white;
                font-size: clamp(14px, 4vw, 16px);
                margin-bottom: 10px;
                box-sizing: border-box;
            }

            .username-input:focus {
                outline: none;
                background: rgba(255,255,255,0.2);
            }

            .username-edit-actions {
                display: flex;
                gap: 10px;
            }

            .username-save-btn, .username-cancel-btn {
                flex: 1;
                padding: clamp(6px, 2vw, 8px);
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-weight: bold;
                transition: all 0.2s;
                font-size: clamp(12px, 3vw, 14px);
            }

            .username-save-btn {
                background: #4caf50;
                color: white;
            }

            .username-save-btn:hover {
                background: #45a049;
            }

            .username-cancel-btn {
                background: #ff4444;
                color: white;
            }

            .username-cancel-btn:hover {
                background: #ff6666;
            }

            .profile-joined {
                font-size: clamp(12px, 3vw, 14px);
                opacity: 0.8;
            }

            .profile-stats {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: clamp(8px, 2vw, 15px);
                margin-bottom: clamp(15px, 4vw, 30px);
            }

            .stat-card {
                background: rgba(255,255,255,0.1);
                border-radius: clamp(10px, 3vw, 15px);
                padding: clamp(10px, 3vw, 15px);
                text-align: center;
                backdrop-filter: blur(10px);
            }

            .stat-value {
                font-size: clamp(16px, 5vw, 24px);
                font-weight: bold;
                margin-bottom: 5px;
                color: #ffd700;
            }

            .stat-label {
                font-size: clamp(10px, 2.5vw, 12px);
                opacity: 0.8;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            .best-games {
                background: rgba(0,0,0,0.2);
                border-radius: clamp(10px, 3vw, 15px);
                padding: clamp(12px, 3vw, 20px);
                margin-bottom: clamp(15px, 4vw, 30px);
            }

            .best-games-title {
                font-size: clamp(14px, 4vw, 18px);
                font-weight: bold;
                margin-bottom: clamp(8px, 2vw, 15px);
                color: #ffd700;
            }

            .best-game-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: clamp(6px, 2vw, 10px) 0;
                border-bottom: 1px solid rgba(255,255,255,0.1);
                font-size: clamp(12px, 3vw, 14px);
            }

            .best-game-item:last-child {
                border-bottom: none;
            }

            .best-game-name {
                font-weight: 500;
            }

            .best-game-value {
                color: #ffd700;
                font-weight: bold;
            }

            .profile-actions {
                display: flex;
                gap: 10px;
                margin-top: auto;
            }

            .profile-button {
                flex: 1;
                padding: clamp(8px, 2.5vw, 12px);
                border: none;
                border-radius: clamp(8px, 2vw, 10px);
                font-size: clamp(12px, 3vw, 14px);
                font-weight: bold;
                cursor: pointer;
                transition: all 0.2s;
            }

            .profile-button.logout {
                background: #ff4444;
                color: white;
            }

            .profile-button.logout:hover {
                background: #ff6666;
            }

            .profile-button.close {
                background: rgba(255,255,255,0.2);
                color: white;
            }

            .profile-button.close:hover {
                background: rgba(255,255,255,0.3);
            }

            /* Стили для чата */
            .chat-wrapper {
                position: fixed;
                right: 20px;
                bottom: 20px;
                z-index: 10000;
                font-family: 'Rubik', sans-serif;
            }

            .chat-icon {
                width: 60px;
                height: 60px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border-radius: 15px;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                box-shadow: 0 4px 15px rgba(0,0,0,0.3);
                transition: transform 0.2s;
                position: relative;
            }

            .chat-icon:hover {
                transform: scale(1.1);
            }

            .chat-icon-content {
                display: flex;
                flex-direction: column;
                align-items: center;
                color: white;
            }

            .chat-icon-bubble {
                font-size: 24px;
                line-height: 1;
            }

            .chat-icon-text {
                font-size: 10px;
                margin-top: 2px;
            }

            .chat-notification {
                position: absolute;
                top: -5px;
                right: -5px;
                background: #ff4444;
                color: white;
                border-radius: 50%;
                width: 20px;
                height: 20px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 11px;
                font-weight: bold;
                border: 2px solid white;
            }

            .chat-container {
                position: absolute;
                bottom: 0;
                right: 0;
                width: 320px;
                height: 400px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.3);
                display: none;
                flex-direction: column;
                color: white;
                overflow: hidden;
            }

            .chat-container.show {
                display: flex;
            }

            .chat-header {
                padding: 15px 20px;
                background: rgba(0,0,0,0.2);
                cursor: pointer;
                display: flex;
                justify-content: space-between;
                align-items: center;
                font-weight: bold;
            }

            .chat-header .chat-toggle {
                font-size: 20px;
                transition: transform 0.3s;
            }

            .chat-messages {
                flex: 1;
                overflow-y: auto;
                padding: 15px;
                display: flex;
                flex-direction: column;
                scroll-behavior: smooth;
            }

            .message {
                margin-bottom: 10px;
                animation: fadeIn 0.3s;
            }

            @keyframes  fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .message-header {
                display: flex;
                align-items: center;
                margin-bottom: 2px;
            }

            .message-avatar {
                width: 24px;
                height: 24px;
                border-radius: 50%;
                margin-right: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 12px;
                font-weight: bold;
                color: white;
                object-fit: cover;
            }

            .message-username {
                font-size: 13px;
                font-weight: bold;
                color: #ffd700;
            }

            .message-time {
                font-size: 10px;
                color: rgba(255,255,255,0.6);
                margin-left: auto;
            }

            .message-text {
                font-size: 13px;
                padding: 6px 10px;
                background: rgba(255,255,255,0.1);
                border-radius: 10px;
                word-break: break-word;
                margin-left: 32px;
            }

            .message.own .message-text {
                background: #4caf50;
                color: white;
            }

            .chat-input-area {
                padding: 15px;
                display: flex;
                gap: 10px;
                border-top: 1px solid rgba(255,255,255,0.1);
            }

            .chat-input {
                flex: 1;
                padding: 8px 12px;
                border: none;
                border-radius: 20px;
                background: rgba(255,255,255,0.2);
                color: white;
                resize: none;
                font-size: 13px;
            }

            .chat-input::placeholder {
                color: rgba(255,255,255,0.6);
            }

            .chat-input:focus {
                outline: none;
                background: rgba(255,255,255,0.3);
            }

            .chat-send {
                width: 36px;
                height: 36px;
                border: none;
                border-radius: 50%;
                background: #4caf50;
                color: white;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 18px;
                transition: all 0.2s;
            }

            .chat-send:hover {
                transform: scale(1.1);
                background: #45a049;
            }

            /* Кнопка профиля */
            .profile-link {
                cursor: pointer !important;
                display: flex;
                align-items: center;
                gap: 5px;
                padding: 5px 10px;
                border-radius: 10px;
                transition: background 0.2s;
            }

            .profile-link:hover {
                background: rgba(255,255,255,0.1);
            }

            /* Медиа-запросы для мобильных */
            @media (max-width: 768px) {
                .chat-wrapper {
                    right: 10px;
                    bottom: 10px;
                }
                
                .chat-icon {
                    width: 50px;
                    height: 50px;
                }
                
                .chat-icon-bubble {
                    font-size: 20px;
                }
                
                .chat-icon-text {
                    font-size: 8px;
                }
                
                .chat-container {
                    width: 280px;
                    height: 350px;
                }
            }

            /* Стили для баннера FreeKassa */
            .footer-banner {
                text-align: center;
                padding: 20px;
                background: rgba(0,0,0,0.05);
                margin-top: 30px;
            }
            
            .footer-banner img {
                max-width: 100%;
                height: auto;
                border-radius: 5px;
            }
            
            /* Стили для переводов */
            .transfer-btn {
                margin-top: 15px;
                background: #4caf50 !important;
                color: white;
                width: 100%;
                padding: 12px;
                border: none;
                border-radius: 10px;
                font-size: 16px;
                font-weight: bold;
                cursor: pointer;
                transition: 0.3s;
            }

            .transfer-btn:hover {
                background: #45a049 !important;
            }

            .transfer-window {
                margin-top: 20px;
                border-top: 2px solid rgba(255,255,255,0.2);
                padding-top: 20px;
            }

            .transfer-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 15px;
            }

            .transfer-header h3 {
                margin: 0;
                color: #ffd700;
            }

            .close-transfer {
                font-size: 24px;
                cursor: pointer;
                opacity: 0.8;
            }

            .close-transfer:hover {
                opacity: 1;
            }

            .form-group {
                margin-bottom: 15px;
                display: flex;
                gap: 10px;
            }

            .form-group input {
                flex: 1;
                padding: 10px;
                border: 2px solid rgba(255,255,255,0.2);
                border-radius: 8px;
                background: rgba(255,255,255,0.1);
                color: white;
            }

            .check-user-btn {
                padding: 10px 20px;
                background: #ffd700;
                border: none;
                border-radius: 8px;
                color: #333;
                font-weight: bold;
                cursor: pointer;
            }

            .check-user-btn:hover {
                background: #ffed4a;
            }

            .receiver-info {
                background: rgba(255,255,255,0.1);
                padding: 15px;
                border-radius: 10px;
                margin-bottom: 15px;
                display: flex;
                align-items: center;
                gap: 15px;
            }

            .receiver-avatar {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                background: #ffd700;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                font-weight: bold;
            }

            .receiver-details {
                flex: 1;
            }

            .receiver-name {
                font-size: 18px;
                font-weight: bold;
                color: #ffd700;
            }

            .receiver-id {
                font-size: 12px;
                opacity: 0.8;
            }

            .transfer-confirm-btn {
                width: 100%;
                padding: 12px;
                background: #4caf50;
                border: none;
                border-radius: 8px;
                color: white;
                font-weight: bold;
                font-size: 16px;
                cursor: pointer;
                margin-bottom: 20px;
            }

            .transfer-confirm-btn:hover {
                background: #45a049;
            }

            .transfer-history {
                margin-top: 20px;
            }

            .transfer-history h4 {
                color: #ffd700;
                margin-bottom: 15px;
            }

            .history-item {
                background: rgba(255,255,255,0.05);
                padding: 10px;
                border-radius: 8px;
                margin-bottom: 8px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .history-item.sent {
                border-left: 4px solid #ff4444;
            }

            .history-item.received {
                border-left: 4px solid #4caf50;
            }

            .history-amount {
                font-weight: bold;
                color: #ffd700;
            }

            .history-date {
                font-size: 11px;
                opacity: 0.6;
            }

            .history-user {
                font-size: 13px;
            }
        </style>
    </head>
    <body>
        <noscript>You need to enable JavaScript to run this app.</noscript>
        <div id="root"></div>
        <div class="errors" style="display: none"><?php echo e(session('error')); ?></div>

        <!-- МОДАЛЬНОЕ ОКНО ПРОФИЛЯ -->
        <div class="profile-modal" id="profileModal">
            <div class="profile-content">
                <div class="profile-close" onclick="closeProfile()">×</div>
                
                <div class="profile-header">
                    <div class="profile-avatar-container" onclick="document.getElementById('avatarUpload').click()">
                        <img class="profile-avatar" id="profileAvatar" src="" alt="Avatar">
                        <div class="profile-avatar-edit">✎</div>
                    </div>
                    <input type="file" id="avatarUpload" accept="image/jpeg,image/png,image/gif,image/webp" style="display: none" onchange="uploadAvatar(this)">
                    
                    <div class="profile-username-container">
                        <span class="profile-username" id="profileUsername">Загрузка...</span>
                        <button class="edit-username-btn" onclick="showUsernameEdit()">✎</button>
                    </div>
                    
                    <div class="username-edit-form" id="usernameEditForm">
                        <input type="text" class="username-input" id="newUsername" placeholder="Новый ник" maxlength="20">
                        <div class="username-edit-actions">
                            <button class="username-save-btn" onclick="saveUsername()">Сохранить</button>
                            <button class="username-cancel-btn" onclick="hideUsernameEdit()">Отмена</button>
                        </div>
                    </div>
                    <div class="profile-id">ID: <span id="profileId">...</span></div>
                    
                    <div class="profile-joined" id="profileJoined">Загрузка...</div>
                </div>

                <div class="profile-stats">
                    <div class="stat-card">
                        <div class="stat-value" id="profileBalance">0</div>
                        <div class="stat-label">Баланс</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="profileGames">0</div>
                        <div class="stat-label">Всего игр</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="profileWins">0</div>
                        <div class="stat-label">Выигрышей</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="profileTotalWin">0</div>
                        <div class="stat-label">Общий выигрыш</div>
                    </div>
                </div>

                <div class="best-games">
                    <div class="best-games-title">🏆 Лучшие результаты</div>
                    <div class="best-game-item">
                        <span class="best-game-name">🎲 Dice</span>
                        <span class="best-game-value" id="bestDice">0x</span>
                    </div>
                    <div class="best-game-item">
                        <span class="best-game-name">💣 Mines</span>
                        <span class="best-game-value" id="bestMines">0x</span>
                    </div>
                    <div class="best-game-item">
                        <span class="best-game-name">🎡 Wheel</span>
                        <span class="best-game-value" id="bestWheel">0x</span>
                    </div>
                    <div class="best-game-item">
                        <span class="best-game-name">🫧 Bubbles</span>
                        <span class="best-game-value" id="bestBubbles">0x</span>
                    </div>
                </div>

                <!-- КНОПКА ПЕРЕВОДОВ -->
                <button class="profile-button transfer-btn" onclick="showTransferWindow()">💸 Перевести</button>

                <!-- ОКНО ПЕРЕВОДОВ (скрыто по умолчанию) -->
                <div class="transfer-window" id="transferWindow" style="display: none;">
                    <div class="transfer-header">
                        <h3>💸 Перевод средств</h3>
                        <span class="close-transfer" onclick="hideTransferWindow()">×</span>
                    </div>
                    
                    <div class="transfer-content">
                        <div class="form-group">
                            <label>ID получателя</label>
                            <input type="number" id="receiverId" placeholder="Введите ID" min="1">
                            <button class="check-user-btn" onclick="checkUser()">Проверить</button>
                        </div>
                        
                        <div id="receiverInfo" style="display: none;" class="receiver-info"></div>
                        
                        <div class="form-group" id="amountGroup" style="display: none;">
                            <label>Сумма</label>
                            <input type="number" id="amount" placeholder="Сумма перевода" min="1" step="0.01">
                        </div>
                        
                        <button class="transfer-confirm-btn" id="confirmTransfer" style="display: none;" onclick="confirmTransfer()">Перевести</button>
                    </div>
                    
                    <div class="transfer-history" id="transferHistory">
                        <h4>📜 История переводов</h4>
                        <div id="historyList"></div>
                    </div>
                </div>

                <div class="profile-actions">
                    <button class="profile-button close" onclick="closeProfile()">Закрыть</button>
                    <button class="profile-button logout" onclick="logout()">Выйти</button>
                </div>
            </div>
        </div>

        <!-- ГЛОБАЛЬНЫЙ ЧАТ -->
        <div class="chat-wrapper" id="chatWrapper">
            <div class="chat-icon" onclick="toggleChat()">
                <div class="chat-icon-content">
                    <span class="chat-icon-bubble">💬</span>
                    <span class="chat-icon-text">Чат</span>
                </div>
                <div class="chat-notification" id="chatNotification">0</div>
            </div>
            <div class="chat-container" id="chatContainer">
                <div class="chat-header" onclick="toggleChat()">
                    <span>💬 Глобальный чат</span>
                    <span class="chat-toggle">▼</span>
                </div>
                <div class="chat-messages" id="chat-messages"></div>
                <div class="chat-input-area">
                    <textarea class="chat-input" id="chat-input" placeholder="Введите сообщение..." rows="1"></textarea>
                    <button class="chat-send" onclick="sendMessage()">➤</button>
                </div>
            </div>
        </div>

        <!-- БАННЕР FREEKASSA В САМОМ НИЗУ -->
        <div class="footer-banner">
            <a href="https://freekassa.net/" target="_blank" rel="noopener noreferrer">
                <img src="https://cdn.freekassa.net/banners/big-dark-1.png" title="Прием платежей на сайте">
            </a>
        </div>

        <script>
        let currentUserId = null;
        let currentReceiverId = null;
        let currentReceiverName = null;

        document.addEventListener('DOMContentLoaded', function() {
            console.log('✅ Скрипт загружен');

            // === ПРОФИЛЬ ===
            window.openProfile = function(e) {
                if (e) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                document.getElementById('profileModal').classList.add('show');
                loadProfileData();
                return false;
            };

            window.closeProfile = function() {
                document.getElementById('profileModal').classList.remove('show');
                hideUsernameEdit();
            };

            window.logout = function() {
                window.location.href = '/user/logout';
            };

            window.showUsernameEdit = function() {
                document.getElementById('usernameEditForm').classList.add('show');
                document.getElementById('newUsername').value = document.getElementById('profileUsername').textContent;
            };

            window.hideUsernameEdit = function() {
                document.getElementById('usernameEditForm').classList.remove('show');
            };

            window.saveUsername = function() {
                const newUsername = document.getElementById('newUsername').value.trim();
                if (!newUsername) return;

                fetch('/api/user/update-username', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ username: newUsername })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('profileUsername').textContent = newUsername;
                        hideUsernameEdit();
                        document.querySelectorAll('.users-login').forEach(el => {
                            el.textContent = newUsername;
                        });
                    } else {
                        alert('Ошибка: ' + data.message);
                    }
                })
                .catch(error => console.error('Ошибка:', error));
            };

            window.uploadAvatar = function(input) {
                if (input.files && input.files[0]) {
                    const formData = new FormData();
                    formData.append('avatar', input.files[0]);

                    fetch('/api/user/update-avatar', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('profileAvatar').src = data.avatar_url + '?t=' + Date.now();
                        } else {
                            alert('Ошибка загрузки аватарки');
                        }
                    })
                    .catch(error => console.error('Ошибка:', error));
                }
            };


              function loadProfileData() {
    fetch('/api/user/profile')
        .then(response => response.json())
        .then(data => {
            currentUserId = data.id;
            
            // Добавляем отображение ID
            const profileIdEl = document.getElementById('profileId');
            if (profileIdEl) {
                profileIdEl.textContent = data.id;
            }
            
            if (data.avatar) {
                document.getElementById('profileAvatar').src = data.avatar;
            } else {
                document.getElementById('profileAvatar').src = '';
                document.getElementById('profileAvatar').style.background = 'linear-gradient(135deg, #ffd700 0%, #ffa500 100%)';
                document.getElementById('profileAvatar').innerHTML = data.username.charAt(0).toUpperCase();
            }
            document.getElementById('profileUsername').textContent = data.username;
            document.getElementById('profileJoined').textContent = `Участник с ${data.joined}`;
            document.getElementById('profileBalance').textContent = formatNumber(data.balance);
            document.getElementById('profileGames').textContent = data.totalGames;
            document.getElementById('profileWins').textContent = data.totalWins;
            document.getElementById('profileTotalWin').textContent = formatNumber(data.totalWin);
            document.getElementById('bestDice').textContent = data.bestDice + 'x';
            document.getElementById('bestMines').textContent = data.bestMines + 'x';
            document.getElementById('bestWheel').textContent = data.bestWheel + 'x';
            document.getElementById('bestBubbles').textContent = data.bestBubbles + 'x';
        })
        .catch(error => console.error('Ошибка загрузки профиля:', error));
}

            function formatNumber(num) {
                return new Intl.NumberFormat('ru-RU', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(num);
            }

            // === ПЕРЕВОДЫ ===
            window.showTransferWindow = function() {
                document.getElementById('transferWindow').style.display = 'block';
                loadTransferHistory();
            };

            window.hideTransferWindow = function() {
                document.getElementById('transferWindow').style.display = 'none';
                resetTransferForm();
            };

            function resetTransferForm() {
                document.getElementById('receiverId').value = '';
                document.getElementById('receiverInfo').style.display = 'none';
                document.getElementById('amountGroup').style.display = 'none';
                document.getElementById('confirmTransfer').style.display = 'none';
                currentReceiverId = null;
            }

            window.checkUser = function() {
                const userId = document.getElementById('receiverId').value;
                if (!userId) {
                    alert('Введите ID пользователя');
                    return;
                }

                fetch(`/api/transfers/user/${userId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.error) {
                            alert(data.error);
                            return;
                        }

                        currentReceiverId = data.id;
                        currentReceiverName = data.username;

                        const receiverInfo = document.getElementById('receiverInfo');
                        receiverInfo.style.display = 'flex';
                        
                        let avatarHtml = '';
                        if (data.avatar) {
                            avatarHtml = `<img src="${data.avatar}" class="receiver-avatar" style="object-fit: cover;">`;
                        } else {
                            const letter = data.username.charAt(0).toUpperCase();
                            avatarHtml = `<div class="receiver-avatar">${letter}</div>`;
                        }

                        receiverInfo.innerHTML = `
                            ${avatarHtml}
                            <div class="receiver-details">
                                <div class="receiver-name">${data.username}</div>
                                <div class="receiver-id">ID: ${data.id}</div>
                            </div>
                        `;

                        document.getElementById('amountGroup').style.display = 'block';
                        document.getElementById('confirmTransfer').style.display = 'block';
                    })
                    .catch(error => {
                        console.error('Ошибка:', error);
                        alert('Пользователь не найден');
                    });
            };

            window.confirmTransfer = function() {
                const amount = document.getElementById('amount').value;
                
                if (!amount || amount < 1) {
                    alert('Введите корректную сумму');
                    return;
                }

                if (!currentReceiverId) {
                    alert('Сначала проверьте пользователя');
                    return;
                }

                fetch('/api/transfers/send', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        to_user_id: currentReceiverId,
                        amount: amount
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`✅ Переведено ${amount} пользователю ${currentReceiverName}`);
                        
                        document.getElementById('profileBalance').textContent = formatNumber(data.new_balance);
                        
                        loadTransferHistory();
                        
                        resetTransferForm();
                        document.getElementById('receiverId').value = '';
                    } else {
                        alert('Ошибка: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Ошибка:', error);
                    alert('Ошибка при переводе');
                });
            };

            function loadTransferHistory() {
                fetch('/api/transfers/history')
                    .then(response => response.json())
                    .then(transfers => {
                        const historyDiv = document.getElementById('historyList');
                        if (!transfers || transfers.length === 0) {
                            historyDiv.innerHTML = '<div style="text-align: center; opacity: 0.6;">Нет переводов</div>';
                            return;
                        }

                        let html = '';
                        transfers.forEach(t => {
                            const isSent = t.from_user_id === currentUserId;
                            const date = new Date(t.created_at);
                            const dateStr = date.toLocaleDateString('ru-RU') + ' ' + date.toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit' });
                            
                            html += `
                                <div class="history-item ${isSent ? 'sent' : 'received'}">
                                    <div>
                                        <div>${isSent ? '→' : '←'} ${isSent ? t.receiver?.username : t.sender?.username}</div>
                                        <div class="history-date">${dateStr}</div>
                                    </div>
                                    <div class="history-amount">${isSent ? '-' : '+'}${formatNumber(t.amount)} ₽</div>
                                </div>
                            `;
                        });
                        
                        historyDiv.innerHTML = html;
                    })
                    .catch(error => console.error('Ошибка загрузки истории:', error));
            }

            // === ДОБАВЛЯЕМ КНОПКУ ПРОФИЛЯ ИЛИ ВХОДА ===
            setTimeout(() => {
                const headerMenu = document.querySelector('.header-menu');

                if (headerMenu) {
                    document.querySelectorAll('.item').forEach(el => {
                        if (el.textContent.includes('Выход')) {
                            el.style.display = 'none';
                        }
                    });

                    fetch('/api/user/check-auth')
                        .then(response => response.json())
                        .then(data => {
                            if (data.authenticated) {
                                const profileItem = document.createElement('div');
                                profileItem.className = 'item profile-link';
                                profileItem.textContent = 'Профиль';
                                profileItem.onclick = function(e) {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    openProfile();
                                    return false;
                                };
                                headerMenu.appendChild(profileItem);
                                console.log('✅ Кнопка "Профиль" добавлена');
                            } else {
                                const loginItem = document.createElement('a');
                                loginItem.href = '/login';
                                loginItem.className = 'item';
                                loginItem.textContent = 'Вход';
                                loginItem.style.textDecoration = 'none';
                                
                                const registerItem = document.createElement('a');
                                registerItem.href = '/register';
                                registerItem.className = 'item';
                                registerItem.textContent = 'Регистрация';
                                registerItem.style.textDecoration = 'none';
                                
                                headerMenu.appendChild(loginItem);
                                headerMenu.appendChild(registerItem);
                                console.log('✅ Кнопки "Вход" и "Регистрация" добавлены');
                            }
                        })
                        .catch(error => {
                            console.error('Ошибка проверки авторизации:', error);
                            const loginItem = document.createElement('a');
                            loginItem.href = '/login';
                            loginItem.className = 'item';
                            loginItem.textContent = 'Вход';
                            loginItem.style.textDecoration = 'none';
                            
                            const registerItem = document.createElement('a');
                            registerItem.href = '/register';
                            registerItem.className = 'item';
                            registerItem.textContent = 'Регистрация';
                            registerItem.style.textDecoration = 'none';
                            
                            headerMenu.appendChild(loginItem);
                            headerMenu.appendChild(registerItem);
                        });
                }
            }, 1000);

            // === ИСТОРИЯ ИГР ===
            function fillTopTable() {
                const currentPath = window.location.pathname;
                if (currentPath !== '/' && !currentPath.startsWith('/?')) {
                    return;
                }

                const tables = document.querySelectorAll('table');
                if (tables.length === 0) return;

                const topTable = tables[0];

                fetch('/api/recent-games')
                    .then(response => response.json())
                    .then(games => {
                        let tbody = topTable.querySelector('tbody');
                        if (!tbody) {
                            tbody = document.createElement('tbody');
                            topTable.appendChild(tbody);
                        }

                        tbody.innerHTML = '';

                        if (!games || games.length === 0) {
                            const row = tbody.insertRow();
                            const cell = row.insertCell();
                            cell.colSpan = 5;
                            cell.style.textAlign = 'center';
                            cell.style.padding = '20px';
                            cell.textContent = '📭 Нет игр';
                            return;
                        }

                        games.slice(0, 10).forEach(game => {
                            const row = tbody.insertRow();

                            let resultText = 'Ничья';
                            let resultColor = '#ffd700';

                            if (game.result === 'win') {
                                resultText = 'Выигрыш';
                                resultColor = '#4caf50';
                            } else if (game.result === 'lose') {
                                resultText = 'Проигрыш';
                                resultColor = '#f44336';
                            }

                            row.innerHTML = `
                                <td style="padding: 8px;">${game.game_type}</td>
                                <td style="padding: 8px;">${game.user?.username || 'Аноним'}</td>
                                <td style="padding: 8px;">${Number(game.bet_amount).toFixed(2)} ₽</td>
                                <td style="padding: 8px;">${game.win_amount > 0 ? (game.win_amount/game.bet_amount).toFixed(2) + 'x' : '0x'}</td>
                                <td style="padding: 8px; color: ${resultColor}; font-weight: bold;">${resultText}</td>
                            `;
                        });
                    })
                    .catch(error => console.error('Ошибка истории:', error));
            }

            if (window.location.pathname === '/' || window.location.pathname.startsWith('/?')) {
                fillTopTable();
                setInterval(fillTopTable, 3000);
            }

            setTimeout(() => {
                const tables = document.querySelectorAll('table');
                if (tables.length > 1) {
                    tables[1].remove();
                    console.log('✅ Нижняя таблица удалена');
                }
            }, 1000);
        });
        </script>

        <!-- СКРИПТ ДЛЯ ОНЛАЙН СЧЁТЧИКА -->
        <script>
        function updateOnlineCount() {
            fetch('/api/online-total')
                .then(response => response.json())
                .then(data => {
                    document.querySelectorAll('.online-spawn span.ml-1').forEach(el => {
                        el.textContent = data.total;
                    });
                })
                .catch(error => console.error('Ошибка онлайна:', error));
        }

        document.addEventListener('DOMContentLoaded', updateOnlineCount);
        setInterval(updateOnlineCount, 5000);
        </script>

        <!-- СКРИПТ ДЛЯ ЧАТА -->
        <script>
        let chatOpen = false;
        let unreadCount = 0;
        let lastMessageId = 0;
        let messageIds = new Set();

        function toggleChat() {
            const icon = document.querySelector('.chat-icon');
            const container = document.getElementById('chatContainer');
            
            chatOpen = !chatOpen;
            
            if (chatOpen) {
                icon.style.display = 'none';
                container.classList.add('show');
                loadInitialMessages();
                unreadCount = 0;
                document.getElementById('chatNotification').textContent = '0';
            } else {
                icon.style.display = 'flex';
                container.classList.remove('show');
            }
        }

        function loadInitialMessages() {
            fetch('/api/chat/messages')
                .then(response => response.json())
                .then(messages => {
                    const container = document.getElementById('chat-messages');
                    container.innerHTML = '';
                    messageIds.clear();
                    
                    messages.forEach(msg => {
                        addMessageToChat(msg);
                        messageIds.add(msg.id);
                        if (msg.id > lastMessageId) {
                            lastMessageId = msg.id;
                        }
                    });
                    
                    container.scrollTop = container.scrollHeight;
                })
                .catch(error => console.error('Ошибка загрузки чата:', error));
        }

        function checkNewMessages() {
            fetch('/api/chat/messages')
                .then(response => response.json())
                .then(messages => {
                    messages.forEach(msg => {
                        if (!messageIds.has(msg.id)) {
                            addMessageToChat(msg);
                            messageIds.add(msg.id);
                            
                            if (msg.id > lastMessageId) {
                                lastMessageId = msg.id;
                            }
                            
                            if (!chatOpen) {
                                unreadCount++;
                                document.getElementById('chatNotification').textContent = unreadCount;
                            }
                        }
                    });
                })
                .catch(error => console.error('Ошибка проверки новых сообщений:', error));
        }

        function addMessageToChat(msg) {
            const container = document.getElementById('chat-messages');
            const messageDiv = document.createElement('div');
            messageDiv.className = 'message';
            
            const date = new Date(msg.created_at);
            const time = date.toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit' });
            
            let avatarHtml = '';
            if (msg.user?.avatar && msg.user.avatar !== 'null' && msg.user.avatar !== '') {
                avatarHtml = `<img src="${msg.user.avatar}" class="message-avatar" style="object-fit: cover;">`;
            } else {
                const letter = msg.user?.username?.charAt(0).toUpperCase() || '?';
                const color = getAvatarColor(msg.user?.username || '');
                avatarHtml = `<div class="message-avatar" style="background: ${color};">${letter}</div>`;
            }
            
            messageDiv.innerHTML = `
                <div class="message-header">
                    ${avatarHtml}
                    <span class="message-username">${msg.user?.username || 'Аноним'}</span>
                    <span class="message-time">${time}</span>
                </div>
                <div class="message-text">${escapeHtml(msg.message)}</div>
            `;
            
            container.appendChild(messageDiv);
        }

        function getAvatarColor(str) {
            let hash = 0;
            for (let i = 0; i < str.length; i++) {
                hash = str.charCodeAt(i) + ((hash << 5) - hash);
            }
            const hue = hash % 360;
            return `hsl(${hue}, 70%, 50%)`;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function sendMessage() {
            const input = document.getElementById('chat-input');
            const message = input.value.trim();
            
            if (!message) return;
            
            fetch('/api/chat/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ message })
            })
            .then(response => {
                if (response.status === 429) {
                    return response.json().then(data => {
                        throw new Error(data.message);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    const container = document.getElementById('chat-messages');
                    const msgDiv = document.createElement('div');
                    msgDiv.className = 'message own';
                    
                    const date = new Date();
                    const time = date.toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit' });
                    
                    let avatarHtml = '';
                    if (data.message.user?.avatar && data.message.user.avatar !== 'null' && data.message.user.avatar !== '') {
                        avatarHtml = `<img src="${data.message.user.avatar}" class="message-avatar" style="object-fit: cover;">`;
                    } else {
                        const letter = data.message.user?.username?.charAt(0).toUpperCase() || '?';
                        const color = getAvatarColor(data.message.user?.username || '');
                        avatarHtml = `<div class="message-avatar" style="background: ${color};">${letter}</div>`;
                    }
                    
                    msgDiv.innerHTML = `
                        <div class="message-header">
                            ${avatarHtml}
                            <span class="message-username">${data.message.user?.username || 'Аноним'}</span>
                            <span class="message-time">${time}</span>
                        </div>
                        <div class="message-text">${escapeHtml(data.message.message)}</div>
                    `;
                    
                    container.appendChild(msgDiv);
                    messageIds.add(data.message.id);
                    if (data.message.id > lastMessageId) {
                        lastMessageId = data.message.id;
                    }
                    
                    input.value = '';
                    container.scrollTop = container.scrollHeight;
                }
            })
            .catch(error => {
                console.error('Ошибка отправки:', error);
                
                const notification = document.createElement('div');
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: #ff4444;
                    color: white;
                    padding: 10px 20px;
                    border-radius: 5px;
                    z-index: 10001;
                    animation: fadeOut 10s forwards;
                `;
                notification.textContent = error.message || '❌ Слишком часто! Подождите 10 секунд';
                
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.remove();
                }, 10000);
            });
        }

        const style = document.createElement('style');
        style.textContent = `
            @keyframes  fadeOut {
                0% { opacity: 1; }
                80% { opacity: 1; }
                100% { opacity: 0; }
            }
        `;
        document.head.appendChild(style);

        document.addEventListener('DOMContentLoaded', () => {
            loadInitialMessages();
            setInterval(checkNewMessages, 3000);
        });

        document.getElementById('chat-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
        </script>
    </body>
    <?php
        if(isset($_GET['invite'])) {
            session_start();
            $_SESSION['ref'] = $_GET['invite'];
        }
    ?>
    <script>
        const gl = document.createElement("canvas").getContext("webgl");
        const ext = gl.getExtension("WEBGL_debug_renderer_info");

        if (ext) {
            $.post('/user/videocard', {video: gl.getParameter(ext.UNMASKED_RENDERER_WEBGL)})
        }

        new Fingerprint2().get(function(result, components){
            var print = result;
            $.post('/user/fingerprint', {finger: print})
        });
    </script>
    <script src="/js/app.js?v=<?php echo e($settings->file_version); ?>"></script>
    <link rel="stylesheet" href="<?php echo e(asset('assets/app.css')); ?>?v=<?php echo e($settings->file_version); ?>">
    <link rel="stylesheet" class="theme" href="#">
    <link rel="stylesheet" href="<?php echo e(asset('assets/wheel.css')); ?>?v=<?php echo e($settings->file_version); ?>">
    <script src="/js/theme.js?v=<?php echo e($settings->file_version); ?>"></script>
</html>
<?php /**PATH /var/www/casino1/resources/views/app.blade.php ENDPATH**/ ?>