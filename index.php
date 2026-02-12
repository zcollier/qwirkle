<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Qwirkle Tally</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header>
            <div class="header-actions">
                <button class="theme-toggle" onclick="toggleTheme()" aria-label="Toggle theme">
                    <span id="theme-icon"></span>
                </button>
            </div>
            <h1 class="gradient-text">QwirkleTally.com</h1>
            <p class="text-sm" style="color: var(--text-tertiary);">Keep track of Qwirkle scores for 2-4 players</p>
        </header>

        <!-- New Game Button -->
        <div class="mb-8">
            <a href="new.php" class="btn btn-primary btn-lg w-full">+ New Game</a>
        </div>

        <!-- Active Games Section -->
        <section class="mb-8">
            <h2>Active Games (<span id="active-count">0</span>)</h2>
            <div id="active-games-container">
                <div class="loading">Loading games...</div>
            </div>
        </section>

        <!-- Completed Games Section -->
        <section>
            <h2>Completed Games (<span id="completed-count">0</span>)</h2>
            <div id="completed-games-container">
                <div class="loading">Loading games...</div>
            </div>
        </section>
    </div>

    <script src="assets/js/theme.js"></script>
    <script src="assets/js/utils.js"></script>
    <script>
        // Load games on page load
        async function loadGames() {
            try {
                // Add timestamp to prevent caching
                const response = await apiRequest(`games.php?_=${Date.now()}`);

                if (response.success) {
                    const games = response.data;
                    const activeGames = games.filter(g => g.status === 'active');
                    const completedGames = games.filter(g => g.status === 'completed');

                    // Update counts
                    document.getElementById('active-count').textContent = activeGames.length;
                    document.getElementById('completed-count').textContent = completedGames.length;

                    // Render active games
                    renderActiveGames(activeGames);

                    // Render completed games
                    renderCompletedGames(completedGames);
                }
            } catch (error) {
                document.getElementById('active-games-container').innerHTML =
                    '<div class="error">Failed to load games</div>';
                document.getElementById('completed-games-container').innerHTML =
                    '<div class="error">Failed to load games</div>';
            }
        }

        function renderActiveGames(games) {
            const container = document.getElementById('active-games-container');

            if (games.length === 0) {
                container.innerHTML = `
                    <div class="card text-center">
                        <p style="color: var(--text-tertiary);">No active games yet</p>
                        <p class="text-sm mt-2" style="color: var(--text-quaternary);">Start a new game to begin tracking scores</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = games.map(game => {
                const sortedPlayers = sortPlayersByScore(game.players);
                const leader = sortedPlayers[0];

                return `
                    <a href="game.php?id=${game.id}" class="card card-link mb-4">
                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <p class="font-semibold" style="color: var(--text-primary);">
                                    Round ${game.current_round}
                                </p>
                                <p class="text-sm" style="color: var(--text-tertiary);">
                                    ${game.player_count} players
                                </p>
                            </div>
                            <div style="text-align: right;">
                                <p class="text-xs" style="color: var(--text-quaternary);">Leading</p>
                                <p class="font-bold" style="color: var(--qwirkle-${leader.color_theme});">
                                    ${escapeHtml(leader.player_name)}
                                </p>
                                <p class="text-sm" style="color: var(--text-tertiary);">
                                    ${leader.total_score} pts
                                </p>
                            </div>
                        </div>
                        <div style="padding: 0.75rem; background: var(--bg-tertiary); border-radius: 0.5rem;">
                            ${sortedPlayers.map(player => `
                                <p style="color: var(--text-primary); font-size: 0.95rem; margin-bottom: 0.25rem; display: flex; align-items: center; gap: 0.5rem;">
                                    <span style="width: 1rem; height: 1rem; border-radius: 50%; background: var(--qwirkle-${player.color_theme}); flex-shrink: 0;"></span>
                                    <span class="font-semibold">${escapeHtml(player.player_name)}</span>: ${player.total_score}
                                </p>
                            `).join('')}
                        </div>
                    </a>
                `;
            }).join('');
        }

        function renderCompletedGames(games) {
            const container = document.getElementById('completed-games-container');

            if (games.length === 0) {
                container.innerHTML = `
                    <div class="card text-center">
                        <p style="color: var(--text-tertiary);">No completed games</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = games.map(game => {
                const sortedPlayers = sortPlayersByScore(game.players);
                const winner = sortedPlayers[0];

                return `
                    <a href="history.php?id=${game.id}" class="card card-link mb-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-semibold flex items-center gap-2" style="color: var(--text-primary);">
                                    <span style="color: var(--qwirkle-yellow);">🏆</span>
                                    ${escapeHtml(winner.player_name)}
                                </p>
                                <p class="text-sm" style="color: var(--text-tertiary);">
                                    ${game.player_count} players • ${winner.total_score} points
                                </p>
                            </div>
                            <p class="text-xs" style="color: var(--text-quaternary);">
                                ${formatDate(game.completed_at)}
                            </p>
                        </div>
                    </a>
                `;
            }).join('');
        }

        // Load games on page load
        loadGames();

        // Auto-refresh every 5 seconds
        setInterval(loadGames, 5000);
    </script>
</body>
</html>
