<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Game History - Qwirkle Score Tracker</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1 id="game-status">Game Complete</h1>
                    <p class="text-sm" style="color: var(--text-tertiary);" id="player-count-text"></p>
                </div>
                <div class="flex gap-2">
                    <button class="theme-toggle" onclick="toggleTheme()" aria-label="Toggle theme">
                        <span id="theme-icon"></span>
                    </button>
                    <a href="index.php" class="btn btn-secondary">Home</a>
                </div>
            </div>
        </header>

        <div id="error-container" class="hidden"></div>

        <div id="game-container">
            <div class="loading">Loading game history...</div>
        </div>

        <!-- Action Buttons -->
        <section class="mt-8 flex gap-3">
            <a href="index.php" class="btn btn-gradient-blue flex-1">Back to Home</a>
            <a href="new.php" class="btn btn-gradient-warm flex-1">New Game</a>
        </section>
    </div>

    <script src="assets/js/theme.js"></script>
    <script src="assets/js/utils.js"></script>
    <script>
        const gameId = getUrlParam('id');
        let gameData = null;

        async function loadGame() {
            try {
                const response = await apiRequest(`game.php?id=${gameId}`);
                if (response.success) {
                    gameData = response.data;
                    document.getElementById('player-count-text').textContent = `${gameData.player_count} Players`;
                    renderGame();
                }
            } catch (error) {
                document.getElementById('game-container').innerHTML =
                    '<div class="error">Failed to load game</div>';
            }
        }

        function renderGame() {
            const container = document.getElementById('game-container');
            const sortedPlayers = sortPlayersByScore(gameData.players);
            const winner = sortedPlayers[0];

            container.innerHTML = `
                <!-- Game Summary -->
                ${gameData.status === 'completed' ? `
                    <section class="mb-8">
                        <div class="card" style="background: var(--bg-secondary); padding: 1.5rem;">
                            <div style="text-align: center; margin-bottom: 1.5rem;">
                                <p style="font-size: 3rem;">🏆</p>
                                <h2 style="color: var(--text-primary); margin-bottom: 0.5rem;">
                                    ${escapeHtml(winner.player_name)} Wins!
                                </h2>
                                <p style="font-size: 2rem; font-weight: bold; color: var(--qwirkle-${winner.color_theme});">
                                    ${winner.total_score} points
                                </p>
                            </div>

                            <div class="flex flex-col gap-3">
                                ${sortedPlayers.map((player, index) => `
                                    <div class="flex items-center justify-between p-3" style="background: var(--bg-tertiary); border-radius: 0.5rem;">
                                        <div class="flex items-center gap-3">
                                            <div style="width: 2rem; height: 2rem; border-radius: 50%; background: var(--qwirkle-${player.color_theme}); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                                ${player.player_order}
                                            </div>
                                            <div>
                                                <p class="font-semibold" style="color: var(--text-primary);">
                                                    ${index === 0 ? '👑 ' : ''}${escapeHtml(player.player_name)}
                                                </p>
                                                <p class="text-sm" style="color: var(--text-tertiary);">
                                                    ${index === 0 ? '1st Place' : index === 1 ? '2nd Place' : index === 2 ? '3rd Place' : '4th Place'}
                                                </p>
                                            </div>
                                        </div>
                                        <div style="text-align: right;">
                                            <p style="font-size: 1.5rem; font-weight: bold; color: var(--qwirkle-${player.color_theme});">
                                                ${player.total_score}
                                            </p>
                                        </div>
                                    </div>
                                `).join('')}
                            </div>

                            <div class="mt-4 pt-4" style="border-top: 1px solid var(--border-primary);">
                                <div class="flex justify-between text-sm" style="color: var(--text-tertiary);">
                                    <span>Game Duration:</span>
                                    <span>${calculateDuration(gameData.started_at, gameData.completed_at)}</span>
                                </div>
                                <div class="flex justify-between text-sm mt-2" style="color: var(--text-tertiary);">
                                    <span>Total Rounds:</span>
                                    <span>${gameData.current_round - 1}</span>
                                </div>
                                <div class="flex justify-between text-sm mt-2" style="color: var(--text-tertiary);">
                                    <span>Completed:</span>
                                    <span>${formatDateTime(gameData.completed_at)}</span>
                                </div>
                            </div>
                        </div>
                    </section>
                ` : ''}

                <!-- Complete Score History -->
                <section>
                    <h2 class="mb-3">Complete Score History</h2>
                    <p class="text-xs mb-3" style="color: var(--text-quaternary);">
                        Score editing is only available during active games
                    </p>
                    ${renderScoreHistory()}
                </section>
            `;
        }

        function renderScoreHistory() {
            if (gameData.score_entries.length === 0) {
                return '<div class="text-center" style="padding: 2rem; color: var(--text-tertiary);"><p>No scores recorded</p></div>';
            }

            return gameData.score_entries.map(entry => {
                const player = gameData.players.find(p => p.id === entry.player_id);
                if (!player) return '';

                return `
                    <div class="score-entry">
                        <div class="score-entry-player" style="background: var(--qwirkle-${player.color_theme});">
                            ${player.player_order}
                        </div>
                        <div class="score-entry-info">
                            <div class="flex items-center gap-2">
                                <p class="font-semibold" style="color: var(--text-primary);">${escapeHtml(player.player_name)}</p>
                                ${entry.qwirkle_bonus ? '<span style="color: var(--qwirkle-yellow);">★</span>' : ''}
                            </div>
                            <div class="flex items-center gap-2 text-sm" style="color: var(--text-tertiary);">
                                <span>Round ${entry.round_number}</span>
                                ${entry.notes ? `<span>•</span><span>${escapeHtml(entry.notes)}</span>` : ''}
                            </div>
                        </div>
                        <div class="score-entry-points" style="color: var(--qwirkle-${player.color_theme});">
                            +${entry.total_points}
                            ${entry.bonus_points > 0 ? `<br><span class="text-xs" style="color: var(--qwirkle-yellow);">+${entry.bonus_points} bonus</span>` : ''}
                        </div>
                    </div>
                `;
            }).join('');
        }

        function calculateDuration(startTime, endTime) {
            const start = new Date(startTime);
            const end = new Date(endTime);
            const diff = Math.floor((end - start) / 1000 / 60); // minutes

            if (diff < 60) {
                return `${diff} minutes`;
            }

            const hours = Math.floor(diff / 60);
            const mins = diff % 60;
            return `${hours}h ${mins}m`;
        }

        // Load game on page load
        loadGame();
    </script>
</body>
</html>
