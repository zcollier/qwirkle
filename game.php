<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Game - Qwirkle Score Tracker</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header style="margin-bottom: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1 id="round-title">Round 1</h1>
                    <p class="text-sm" style="color: var(--text-tertiary);" id="game-id-display"></p>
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

        <!-- Game ID Verification Modal -->
        <div id="game-id-modal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 style="color: var(--text-primary);">Enter Game ID</h3>
                </div>

                <div class="mb-4">
                    <p class="text-sm mb-4" style="color: var(--text-tertiary);">Enter the Game ID to access this game</p>
                    <input type="text" id="game-id-input" placeholder="Enter code" maxlength="3" pattern="[0-9]*" inputmode="numeric" style="text-align: center; font-size: 1.5rem; font-weight: bold;">
                    <div id="game-id-error" class="error hidden" style="margin-top: 0.5rem;">Invalid Game ID</div>
                </div>

                <button class="btn btn-gradient-blue w-full" onclick="verifyGameId()" style="font-size: 1.5em;">Access Game</button>
            </div>
        </div>

        <div id="game-container">
            <div class="loading">Loading game...</div>
        </div>

        <!-- Edit Score Modal -->
        <div id="edit-modal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h3 style="color: var(--text-primary);">Edit Score</h3>
                        <p class="text-sm" style="color: var(--text-tertiary);" id="edit-player-name"></p>
                    </div>
                    <button class="modal-close" onclick="closeEditModal()">×</button>
                </div>

                <div id="edit-modal-error" class="hidden"></div>

                <div class="mb-4 card">
                    <p class="text-sm" style="color: var(--text-tertiary);" id="edit-original-info"></p>
                </div>

                <div class="mb-4">
                    <label>Base Score</label>
                    <div class="keypad-display" id="edit-keypad-display">0</div>
                    <div class="keypad-grid">
                        <button class="keypad-btn" onclick="editKeypad.handleInput('1')">1</button>
                        <button class="keypad-btn" onclick="editKeypad.handleInput('2')">2</button>
                        <button class="keypad-btn" onclick="editKeypad.handleInput('3')">3</button>
                        <button class="keypad-btn" onclick="editKeypad.handleInput('4')">4</button>
                        <button class="keypad-btn" onclick="editKeypad.handleInput('5')">5</button>
                        <button class="keypad-btn" onclick="editKeypad.handleInput('6')">6</button>
                        <button class="keypad-btn" onclick="editKeypad.handleInput('7')">7</button>
                        <button class="keypad-btn" onclick="editKeypad.handleInput('8')">8</button>
                        <button class="keypad-btn" onclick="editKeypad.handleInput('9')">9</button>
                        <button class="keypad-btn" onclick="editKeypad.handleInput('C')">C</button>
                        <button class="keypad-btn" onclick="editKeypad.handleInput('0')">0</button>
                        <button class="keypad-btn" onclick="editKeypad.handleInput('⌫')">⌫</button>
                    </div>
                </div>

                <label class="checkbox-label mb-4">
                    <input type="checkbox" id="edit-qwirkle-bonus">
                    <div>
                        <p class="font-semibold" style="color: var(--text-primary);">Qwirkle Bonus</p>
                        <p class="text-xs" style="color: var(--text-tertiary);">Add +6 bonus points</p>
                    </div>
                </label>

                <div class="mb-4">
                    <label for="edit-notes">Notes (optional)</label>
                    <input type="text" id="edit-notes" placeholder="e.g., 'Corrected from 8 to 10'" maxlength="200">
                </div>

                <div class="flex gap-3">
                    <button class="btn" style="background: rgba(230, 57, 70, 0.2); color: #dc2626; border: 1px solid rgba(230, 57, 70, 0.5);" onclick="deleteScore()">
                        Delete
                    </button>
                    <button class="btn btn-secondary flex-1" onclick="closeEditModal()">Cancel</button>
                    <button class="btn btn-gradient-blue flex-1" onclick="saveEditedScore()" id="save-edit-btn">
                        Save
                    </button>
                </div>
            </div>
        </div>

        <!-- Custom Score Modal -->
        <div id="custom-score-modal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 style="color: var(--text-primary);">Custom Score</h3>
                    <button class="modal-close" onclick="closeCustomModal()">×</button>
                </div>

                <div class="mb-4">
                    <div class="keypad-display" id="custom-keypad-display">0</div>
                    <div class="keypad-grid">
                        <button class="keypad-btn" onclick="customKeypad.handleInput('1')">1</button>
                        <button class="keypad-btn" onclick="customKeypad.handleInput('2')">2</button>
                        <button class="keypad-btn" onclick="customKeypad.handleInput('3')">3</button>
                        <button class="keypad-btn" onclick="customKeypad.handleInput('4')">4</button>
                        <button class="keypad-btn" onclick="customKeypad.handleInput('5')">5</button>
                        <button class="keypad-btn" onclick="customKeypad.handleInput('6')">6</button>
                        <button class="keypad-btn" onclick="customKeypad.handleInput('7')">7</button>
                        <button class="keypad-btn" onclick="customKeypad.handleInput('8')">8</button>
                        <button class="keypad-btn" onclick="customKeypad.handleInput('9')">9</button>
                        <button class="keypad-btn" onclick="customKeypad.handleInput('C')">C</button>
                        <button class="keypad-btn" onclick="customKeypad.handleInput('0')">0</button>
                        <button class="keypad-btn" onclick="customKeypad.handleInput('⌫')">⌫</button>
                    </div>
                </div>

                <label class="checkbox-label mb-4">
                    <input type="checkbox" id="custom-qwirkle">
                    <div>
                        <p class="font-semibold" style="color: var(--text-primary);">Qwirkle Bonus</p>
                        <p class="text-xs" style="color: var(--text-tertiary);">Add +6 bonus points</p>
                    </div>
                </label>

                <div class="mb-4">
                    <label for="custom-notes">Notes (optional)</label>
                    <input type="text" id="custom-notes" placeholder="e.g., 'Special play'" maxlength="200">
                </div>

                <div class="flex gap-3">
                    <button class="btn btn-secondary flex-1" onclick="closeCustomModal()">Cancel</button>
                    <button class="btn btn-gradient-blue flex-1" onclick="submitCustomScore()">Add Score</button>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/theme.js"></script>
    <script src="assets/js/utils.js"></script>
    <script>
        const gameId = getUrlParam('id');
        let gameData = null;
        let currentPlayer = null;
        let editingEntry = null;
        let showAllScores = false;
        let gameIdVerified = false;
        const customKeypad = new NumberKeypad('custom-keypad-display');
        const editKeypad = new NumberKeypad('edit-keypad-display');

        // Extract 9th, 4th, and 6th numeric digits from UUID, then multiply by 2, then truncate to 3 digits
        function getGameDisplayId(uuid) {
            const numericChars = uuid.replace(/[^0-9]/g, '');
            const digit9 = numericChars[8] || '0';  // 9th digit (index 8)
            const digit4 = numericChars[3] || '0';  // 4th digit (index 3)
            const digit6 = numericChars[5] || '0';  // 6th digit (index 5)
            const threeDigitNumber = parseInt(digit9 + digit4 + digit6);
            const multiplied = threeDigitNumber * 2;
            // Truncate to first 3 digits
            return multiplied.toString().substring(0, 3);
        }

        // Check if game ID is already verified in this session
        function isGameIdVerified() {
            const verified = sessionStorage.getItem(`game_verified_${gameId}`);
            return verified === 'true';
        }

        // Verify entered game ID
        function verifyGameId() {
            const input = document.getElementById('game-id-input');
            const enteredId = input.value.trim();
            const errorDiv = document.getElementById('game-id-error');

            // Calculate expected ID
            const expectedId = getGameDisplayId(gameId);

            if (enteredId === expectedId) {
                // Correct! Store verification and load game
                sessionStorage.setItem(`game_verified_${gameId}`, 'true');
                gameIdVerified = true;
                hideModal('game-id-modal');
                errorDiv.classList.add('hidden');
                loadGame(true);
            } else {
                // Incorrect
                errorDiv.classList.remove('hidden');
                input.value = '';
                input.focus();
            }
        }

        // Show game ID verification modal
        function showGameIdModal() {
            showModal('game-id-modal');
            const input = document.getElementById('game-id-input');
            input.value = '';
            input.focus();
            document.getElementById('game-id-error').classList.add('hidden');
        }

        async function loadGame(bustCache = false) {
            // Don't run auto-refresh if the game ID modal is open
            const modal = document.getElementById('game-id-modal');
            if (modal && modal.classList.contains('show')) {
                return;
            }

            try {
                // Add timestamp and random value to prevent caching
                const cacheBuster = bustCache ? `&_=${Date.now()}&r=${Math.random()}` : '';
                const response = await apiRequest(`game.php?id=${gameId}${cacheBuster}`);
                if (response.success) {
                    gameData = response.data;

                    // Check if completed - completed games don't need verification
                    if (gameData.status === 'completed') {
                        redirect(`history.php?id=${gameId}`);
                        return;
                    }

                    // For active games, check if verification is required
                    if (!gameIdVerified && !isGameIdVerified()) {
                        showGameIdModal();
                        return;
                    }

                    gameIdVerified = true;
                    currentPlayer = getCurrentPlayer(gameData.players, gameData.current_round, gameData.score_entries);
                    renderGame();
                }
            } catch (error) {
                console.error('Error loading game:', error);
                document.getElementById('game-container').innerHTML =
                    '<div class="error">Failed to load game</div>';
            }
        }

        function renderGame() {
            document.getElementById('round-title').textContent = `Round ${gameData.current_round}`;
            document.getElementById('game-id-display').textContent = `Game ID: ${getGameDisplayId(gameData.id)}`;

            // Preserve checkbox state before re-rendering
            const existingCheckbox = document.getElementById('quick-qwirkle');
            const wasChecked = existingCheckbox ? existingCheckbox.checked : false;

            const container = document.getElementById('game-container');
            const sortedPlayers = [...gameData.players].sort((a, b) => a.player_order - b.player_order);

            // Color to rgba mapping for 10% opacity backgrounds
            const colorBackgrounds = {
                'red': 'rgba(230, 57, 70, 0.1)',
                'orange': 'rgba(247, 127, 0, 0.1)',
                'yellow': 'rgba(252, 191, 73, 0.1)',
                'green': 'rgba(6, 167, 125, 0.1)',
                'blue': 'rgba(29, 53, 87, 0.1)',
                'purple': 'rgba(131, 56, 236, 0.1)'
            };

            container.innerHTML = `
                <!-- Player Cards -->
                <section class="mb-4">
                    <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                        ${sortedPlayers.map(player => {
                            const cardFlex = gameData.player_count === 4 ? 'flex: 1 1 calc(50% - 0.375rem); min-width: 0;' : 'flex: 1; min-width: 0;';
                            return `
                            <div class="player-card ${player.id === currentPlayer.id ? 'active' : ''}"
                                 style="border-color: ${player.id === currentPlayer.id ? `var(--qwirkle-${player.color_theme})` : 'var(--border-primary)'}; background: ${colorBackgrounds[player.color_theme]}; ${cardFlex}">
                                <div style="text-align: center; margin-bottom: 0.5rem;">
                                    <p class="font-semibold" style="color: var(--text-primary);">${escapeHtml(player.player_name)}</p>
                                </div>
                                <div style="text-align: center;">
                                    <p style="font-size: 2rem; font-weight: bold; color: var(--qwirkle-${player.color_theme});">
                                        ${player.total_score}
                                    </p>
                                </div>
                            </div>
                            `;
                        }).join('')}
                    </div>
                </section>

                <!-- Score Entry -->
                <section class="mb-6">
                    <div class="flex justify-between items-center mb-3">
                        <h2>Quick Score Entry</h2>
                        <label class="checkbox-label" style="margin: 0; padding: 0.5rem 0.75rem; cursor: pointer; position: relative; top: -0.5rem;">
                            <input type="checkbox" id="quick-qwirkle">
                            <span class="font-semibold" style="color: var(--text-primary); font-size: 0.875rem;">+6 Qwirkle Bonus</span>
                        </label>
                    </div>
                    <div class="score-grid">
                        ${[2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13].map(score => `
                            <button class="score-btn" data-score="${score}"
                                    onmousedown="this.style.background='var(--text-primary)'; this.style.color='var(--bg-primary)';"
                                    onmouseup="this.style.background=''; this.style.color='';"
                                    ontouchstart="this.style.background='var(--text-primary)'; this.style.color='var(--bg-primary)';"
                                    ontouchend="this.style.background=''; this.style.color='';"
                                    style="-webkit-tap-highlight-color: transparent; outline: none;">
                                ${score}
                            </button>
                        `).join('')}
                    </div>
                    <button class="btn btn-secondary w-full mt-3 custom-score-btn" style="font-size: 1.5em;">
                        Enter Custom Points
                    </button>
                </section>

                <!-- Score History -->
                <section class="mb-6">
                    <div class="flex justify-between items-center mb-3">
                        <h2>Recent Scores</h2>
                    </div>
                    <p class="text-xs mb-2" style="color: var(--text-quaternary);">Tap any entry to edit</p>
                    ${renderScoreHistory()}
                    ${gameData.score_entries.length > 5 ? `
                        <div class="text-center mt-3">
                            <a href="#" class="toggle-scores-link" style="color: var(--qwirkle-blue); text-decoration: none; font-size: 0.875rem;">
                                ${showAllScores ? 'Show Less' : 'Show All'}
                            </a>
                        </div>
                    ` : ''}
                </section>

                <!-- End Game Button -->
                <section>
                    <button class="btn btn-secondary w-full end-game-btn" style="font-size: 1.5em;">End Game</button>
                </section>
            `;

            // Restore checkbox state after re-rendering
            const newCheckbox = document.getElementById('quick-qwirkle');
            if (newCheckbox && wasChecked) {
                newCheckbox.checked = true;
            }
        }

        function renderScoreHistory() {
            if (gameData.score_entries.length === 0) {
                return '<div class="text-center" style="padding: 2rem; color: var(--text-tertiary);"><p>No scores yet</p><p class="text-sm mt-2">Add your first score to begin!</p></div>';
            }

            const entriesToShow = showAllScores ? gameData.score_entries : gameData.score_entries.slice(0, 5);
            return entriesToShow.map((entry, index) => {
                const player = gameData.players.find(p => p.id === entry.player_id);
                if (!player) return '';

                // Check if this is first or last entry in its round
                const prevEntry = entriesToShow[index - 1];
                const nextEntry = entriesToShow[index + 1];
                const isFirstInRound = !prevEntry || prevEntry.round_number !== entry.round_number;
                const isLastInRound = !nextEntry || nextEntry.round_number !== entry.round_number;

                // Determine border radius
                let borderRadius = '';
                if (isFirstInRound && isLastInRound) {
                    borderRadius = '2rem'; // All corners rounded (single entry in round)
                } else if (isFirstInRound) {
                    borderRadius = '2rem 2rem 0 0'; // Top corners only
                } else if (isLastInRound) {
                    borderRadius = '0 0 2rem 2rem'; // Bottom corners only
                } else {
                    borderRadius = '0'; // No rounded corners
                }

                return `
                    <div class="score-entry editable" data-entry='${JSON.stringify(entry)}' style="margin-bottom: ${isLastInRound ? '0.5rem' : '0.0625rem'}; border-radius: ${borderRadius};">
                        <div class="score-entry-player" style="background: var(--qwirkle-${player.color_theme});">
                            ${player.player_order}
                        </div>
                        <div class="score-entry-info">
                            <div class="flex items-center gap-2">
                                <p class="font-semibold" style="color: var(--text-primary);">${escapeHtml(player.player_name)}</p>
                                ${entry.qwirkle_bonus ? '<span style="color: var(--qwirkle-indicator);">★ Qwirkle!</span>' : ''}
                            </div>
                            <div class="flex items-center gap-2 text-sm" style="color: var(--text-tertiary);">
                                <span>Round ${entry.round_number}</span>
                                ${entry.notes ? `<span>•</span><span>${escapeHtml(entry.notes)}</span>` : ''}
                            </div>
                        </div>
                        <div class="score-entry-points" style="color: var(--qwirkle-${player.color_theme}); padding-right: 0.75rem;">
                            +${entry.total_points}
                        </div>
                    </div>
                `;
            }).join('');
        }

        async function addScore(baseScore, qwirkleBonus, notes = '') {
            hideError();
            try {
                await apiRequest(`score.php?id=${gameId}`, {
                    method: 'POST',
                    body: JSON.stringify({
                        playerId: currentPlayer.id,
                        baseScore,
                        qwirkleBonus,
                        notes
                    })
                });
                hapticFeedback();
                // Force fresh data by busting cache
                await loadGame(true);
            } catch (error) {
                console.error('Error adding score:', error);
                showError(error.message || 'Failed to add score');
            }
        }

        function showCustomModal() {
            customKeypad.reset();
            document.getElementById('custom-qwirkle').checked = false;
            document.getElementById('custom-notes').value = '';
            showModal('custom-score-modal');
        }

        function closeCustomModal() {
            hideModal('custom-score-modal');
        }

        async function submitCustomScore() {
            const baseScore = customKeypad.getValue();
            if (baseScore < 1) {
                alert('Score must be at least 1');
                return;
            }

            const qwirkleBonus = document.getElementById('custom-qwirkle').checked;
            const notes = document.getElementById('custom-notes').value.trim();

            await addScore(baseScore, qwirkleBonus, notes);
            closeCustomModal();
        }

        function openEditModal(entry) {
            editingEntry = entry;
            const player = gameData.players.find(p => p.id === entry.player_id);

            document.getElementById('edit-player-name').textContent =
                `${player.player_name} • Round ${entry.round_number}`;
            document.getElementById('edit-original-info').textContent =
                `Original: ${entry.base_score} points${entry.qwirkle_bonus ? ' + Qwirkle bonus (6)' : ''} = ${entry.total_points} total`;

            editKeypad.setValue(entry.base_score);
            document.getElementById('edit-qwirkle-bonus').checked = entry.qwirkle_bonus;
            document.getElementById('edit-notes').value = entry.notes || '';

            showModal('edit-modal');
        }

        function closeEditModal() {
            hideModal('edit-modal');
            editingEntry = null;
        }

        async function saveEditedScore() {
            const baseScore = editKeypad.getValue();
            if (baseScore < 0) {
                alert('Score must be non-negative');
                return;
            }

            const saveBtn = document.getElementById('save-edit-btn');
            saveBtn.disabled = true;
            saveBtn.textContent = 'Saving...';

            try {
                const qwirkleBonus = document.getElementById('edit-qwirkle-bonus').checked;
                const notes = document.getElementById('edit-notes').value.trim();

                await apiRequest(`score_update.php?gameId=${gameId}&entryId=${editingEntry.id}`, {
                    method: 'PATCH',
                    body: JSON.stringify({ baseScore, qwirkleBonus, notes })
                });

                hapticFeedback();
                await loadGame(true);
                closeEditModal();
            } catch (error) {
                alert(error.message || 'Failed to update score');
            } finally {
                saveBtn.disabled = false;
                saveBtn.textContent = 'Save';
            }
        }

        async function deleteScore() {
            if (!confirmAction('Are you sure you want to delete this score entry?')) {
                return;
            }

            try {
                await apiRequest(`score_update.php?gameId=${gameId}&entryId=${editingEntry.id}`, {
                    method: 'DELETE'
                });
                hapticFeedback();
                await loadGame(true);
                closeEditModal();
            } catch (error) {
                alert(error.message || 'Failed to delete score');
            }
        }

        async function endGame() {
            if (!confirmAction('Are you sure you want to end this game?')) {
                return;
            }

            try {
                await apiRequest(`complete.php?id=${gameId}`, { method: 'POST' });
                redirect(`history.php?id=${gameId}`);
            } catch (error) {
                showError(error.message || 'Failed to end game');
            }
        }

        // Event delegation for dynamically rendered buttons
        document.addEventListener('click', function(e) {
            // Score buttons
            if (e.target.classList.contains('score-btn') && e.target.dataset.score) {
                e.preventDefault();
                e.stopPropagation();
                const score = parseInt(e.target.dataset.score);
                const qwirkleBonus = document.getElementById('quick-qwirkle')?.checked || false;
                // Uncheck the qwirkle checkbox BEFORE adding score (so it stays unchecked after re-render)
                if (qwirkleBonus) {
                    const checkbox = document.getElementById('quick-qwirkle');
                    if (checkbox) checkbox.checked = false;
                }
                // Remove focus from button
                e.target.blur();
                addScore(score, qwirkleBonus);
            }
            // Toggle show all scores link
            else if (e.target.classList.contains('toggle-scores-link')) {
                e.preventDefault();
                showAllScores = !showAllScores;
                renderGame();
            }
            // Custom score button
            else if (e.target.classList.contains('custom-score-btn')) {
                showCustomModal();
            }
            // End game button
            else if (e.target.classList.contains('end-game-btn')) {
                endGame();
            }
            // Score entry edit (check for the entry itself or child elements)
            else {
                const scoreEntry = e.target.closest('.score-entry.editable');
                if (scoreEntry && scoreEntry.dataset.entry) {
                    const entry = JSON.parse(scoreEntry.dataset.entry);
                    openEditModal(entry);
                }
            }
        });

        // Allow Enter key to submit game ID
        document.getElementById('game-id-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                verifyGameId();
            }
        });

        // Load game on page load
        loadGame(true);

        // Auto-refresh every 3 seconds with cache busting
        setInterval(() => loadGame(true), 3000);
    </script>
</body>
</html>
