<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>New Game - Qwirkle Score Tracker</title>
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
            <h1 class="gradient-text">New Game</h1>
            <p class="text-sm" style="color: var(--text-tertiary);" id="step-description">
                Select number of players
            </p>
        </header>

        <div id="error-container" class="hidden"></div>

        <!-- Step 1: Player Count -->
        <div id="step-count">
            <div class="flex flex-col gap-4 mb-4">
                <button class="btn btn-secondary btn-lg" onclick="selectPlayerCount(2)">2 Players</button>
                <button class="btn btn-secondary btn-lg" onclick="selectPlayerCount(3)">3 Players</button>
                <button class="btn btn-secondary btn-lg" onclick="selectPlayerCount(4)">4 Players</button>
            </div>
            <button class="btn btn-secondary w-full" onclick="redirect('index.php')">Cancel</button>
        </div>

        <!-- Step 2: Enter Names -->
        <div id="step-names" class="hidden">
            <div class="mb-6">
                <label for="player-name">Player <span id="current-player-num">1</span> Name</label>
                <input
                    type="text"
                    id="player-name"
                    placeholder="Enter name"
                    maxlength="20"
                    autocomplete="off"
                />
                <p class="text-xs mt-2" style="color: var(--text-quaternary);">
                    <span id="char-count">0</span>/20 characters
                </p>
            </div>

            <div class="mb-6">
                <label>Select Color</label>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-top: 0.5rem; justify-items: center;">
                    <button class="color-select-btn" data-color="red" onclick="selectColor('red')">
                        <div style="width: 4rem; height: 4rem; background: var(--qwirkle-red); border-radius: 50%;"></div>
                    </button>
                    <button class="color-select-btn" data-color="orange" onclick="selectColor('orange')">
                        <div style="width: 4rem; height: 4rem; background: var(--qwirkle-orange); border-radius: 50%;"></div>
                    </button>
                    <button class="color-select-btn" data-color="yellow" onclick="selectColor('yellow')">
                        <div style="width: 4rem; height: 4rem; background: var(--qwirkle-yellow); border-radius: 50%;"></div>
                    </button>
                    <button class="color-select-btn" data-color="green" onclick="selectColor('green')">
                        <div style="width: 4rem; height: 4rem; background: var(--qwirkle-green); border-radius: 50%;"></div>
                    </button>
                    <button class="color-select-btn" data-color="blue" onclick="selectColor('blue')">
                        <div style="width: 4rem; height: 4rem; background: var(--qwirkle-blue); border-radius: 50%;"></div>
                    </button>
                    <button class="color-select-btn" data-color="purple" onclick="selectColor('purple')">
                        <div style="width: 4rem; height: 4rem; background: var(--qwirkle-purple); border-radius: 50%;"></div>
                    </button>
                </div>
            </div>

            <div class="progress-dots mb-6" id="progress-dots"></div>

            <div class="flex gap-3">
                <button class="btn btn-secondary flex-1" onclick="handleBack()">Back</button>
                <button class="btn btn-gradient-blue flex-1" onclick="handleNext()">
                    <span id="next-btn-text">Next</span>
                </button>
            </div>
        </div>

        <!-- Step 3: Confirm -->
        <div id="step-confirm" class="hidden">
            <div class="card mb-6" id="players-preview"></div>

            <div class="flex gap-3">
                <button class="btn btn-secondary flex-1" onclick="backToNames()">Back</button>
                <button class="btn btn-gradient-warm flex-1" onclick="createGame()" id="create-btn">
                    Start Game
                </button>
            </div>
        </div>
    </div>

    <script src="assets/js/theme.js"></script>
    <script src="assets/js/utils.js"></script>
    <script>
        let step = 'count';
        let playerCount = 0;
        let playerNames = [];
        let playerColors = [];
        let currentNameIndex = 0;
        const availableColors = ['red', 'orange', 'yellow', 'green', 'blue', 'purple'];

        function selectPlayerCount(count) {
            playerCount = count;
            playerNames = Array(count).fill('');
            playerColors = Array(count).fill('');
            currentNameIndex = 0;
            step = 'names';
            showStep();
        }

        function getNextAvailableColor() {
            // Find first color not yet chosen by previous players
            const usedColors = playerColors.slice(0, currentNameIndex).filter(c => c);
            const availableColor = availableColors.find(color => !usedColors.includes(color));
            return availableColor || availableColors[currentNameIndex % availableColors.length];
        }

        function showStep() {
            // Hide all steps
            document.getElementById('step-count').classList.add('hidden');
            document.getElementById('step-names').classList.add('hidden');
            document.getElementById('step-confirm').classList.add('hidden');
            hideError();

            // Show current step
            if (step === 'count') {
                document.getElementById('step-description').textContent = 'Select number of players';
                document.getElementById('step-count').classList.remove('hidden');
            } else if (step === 'names') {
                document.getElementById('step-description').textContent =
                    `Player ${currentNameIndex + 1} of ${playerCount}`;
                document.getElementById('step-names').classList.remove('hidden');
                updateNameStep();
            } else if (step === 'confirm') {
                document.getElementById('step-description').textContent = 'Confirm players';
                document.getElementById('step-confirm').classList.remove('hidden');
                renderPlayersPreview();
            }
        }

        function selectColor(color) {
            playerColors[currentNameIndex] = color;
            updateColorSelection();
        }

        function updateColorSelection() {
            // Remove active class from all buttons
            document.querySelectorAll('.color-select-btn').forEach(btn => {
                btn.style.border = '3px solid transparent';
                btn.style.opacity = '0.5';
            });

            // Add active class to selected color
            const selectedBtn = document.querySelector(`.color-select-btn[data-color="${playerColors[currentNameIndex]}"]`);
            if (selectedBtn) {
                selectedBtn.style.border = '3px solid var(--text-primary)';
                selectedBtn.style.opacity = '1';
            }
        }

        function updateNameStep() {
            const input = document.getElementById('player-name');
            const currentPlayerNum = document.getElementById('current-player-num');
            const nextBtnText = document.getElementById('next-btn-text');
            const charCount = document.getElementById('char-count');

            // Update player number
            currentPlayerNum.textContent = currentNameIndex + 1;

            // Set default color to next available if not already set
            if (!playerColors[currentNameIndex]) {
                playerColors[currentNameIndex] = getNextAvailableColor();
            }

            // Set input value
            input.value = playerNames[currentNameIndex];
            input.focus();

            // Update character count
            charCount.textContent = input.value.length;

            // Update next button text
            nextBtnText.textContent = currentNameIndex < playerCount - 1 ? 'Next' : 'Review';

            // Update color selection
            updateColorSelection();

            // Update progress dots
            updateProgressDots();
        }

        function updateProgressDots() {
            const container = document.getElementById('progress-dots');
            container.innerHTML = '';

            for (let i = 0; i < playerCount; i++) {
                const dot = document.createElement('div');
                dot.className = 'progress-dot';

                if (i === currentNameIndex) {
                    dot.classList.add('active');
                } else if (i < currentNameIndex) {
                    dot.classList.add('completed');
                }

                container.appendChild(dot);
            }
        }

        function handleNext() {
            const input = document.getElementById('player-name');
            const name = input.value.trim();

            if (!name) {
                showError('Please enter a name');
                return;
            }

            if (name.length > 20) {
                showError('Name must be 20 characters or less');
                return;
            }

            playerNames[currentNameIndex] = name;

            if (currentNameIndex < playerCount - 1) {
                currentNameIndex++;
                showStep();
            } else {
                step = 'confirm';
                showStep();
            }
        }

        function handleBack() {
            if (currentNameIndex > 0) {
                // Save current input
                const input = document.getElementById('player-name');
                playerNames[currentNameIndex] = input.value.trim();

                currentNameIndex--;
                showStep();
            } else {
                step = 'count';
                showStep();
            }
        }

        function backToNames() {
            currentNameIndex = playerCount - 1;
            step = 'names';
            showStep();
        }

        function renderPlayersPreview() {
            const container = document.getElementById('players-preview');

            container.innerHTML = playerNames.map((name, index) => {
                const color = playerColors[index];
                return `
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--qwirkle-${color}); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;"
                        >
                            ${index + 1}
                        </div>
                        <div>
                            <p class="font-semibold" style="color: var(--text-primary);">
                                ${escapeHtml(name)}
                            </p>
                            <p class="text-xs" style="color: var(--text-tertiary);">
                                Player ${index + 1}
                            </p>
                        </div>
                    </div>
                `;
            }).join('');
        }

        async function createGame() {
            const createBtn = document.getElementById('create-btn');
            createBtn.disabled = true;
            createBtn.textContent = 'Creating...';
            hideError();

            try {
                const response = await apiRequest('games.php', {
                    method: 'POST',
                    body: JSON.stringify({
                        playerNames: playerNames,
                        playerColors: playerColors
                    })
                });

                if (response.success) {
                    // Auto-verify the game creator
                    sessionStorage.setItem(`game_verified_${response.data.id}`, 'true');
                    hapticFeedback();
                    redirect(`game.php?id=${response.data.id}`);
                } else {
                    throw new Error(response.error);
                }
            } catch (error) {
                showError(error.message || 'Failed to create game');
                createBtn.disabled = false;
                createBtn.textContent = 'Start Game';
            }
        }

        // Character count update
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('player-name');
            if (input) {
                input.addEventListener('input', function() {
                    const charCount = document.getElementById('char-count');
                    charCount.textContent = this.value.length;
                });

                input.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        handleNext();
                    }
                });
            }
        });

        // Initialize
        showStep();
    </script>
</body>
</html>
