/**
 * Utility Functions
 * Common helper functions used throughout the app
 */

// API base URL (relative path works regardless of deployment location)
const API_BASE = 'api';

// Qwirkle color palette
const QWIRKLE_COLORS = ['red', 'orange', 'yellow', 'green', 'blue', 'purple'];

/**
 * Make an API request
 */
async function apiRequest(endpoint, options = {}) {
    try {
        const response = await fetch(`${API_BASE}/${endpoint}`, {
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            },
            ...options
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'API request failed');
        }

        return data;
    } catch (error) {
        console.error('API Error:', error);
        throw error;
    }
}

/**
 * Show error message
 */
function showError(message, containerId = 'error-container') {
    const container = document.getElementById(containerId);
    if (container) {
        container.innerHTML = `<div class="error">${message}</div>`;
        container.classList.remove('hidden');
    }
}

/**
 * Hide error message
 */
function hideError(containerId = 'error-container') {
    const container = document.getElementById(containerId);
    if (container) {
        container.innerHTML = '';
        container.classList.add('hidden');
    }
}

/**
 * Show success message
 */
function showSuccess(message, containerId = 'success-container') {
    const container = document.getElementById(containerId);
    if (container) {
        container.innerHTML = `<div class="success">${message}</div>`;
        container.classList.remove('hidden');
        setTimeout(() => hideSuccess(containerId), 3000);
    }
}

/**
 * Hide success message
 */
function hideSuccess(containerId = 'success-container') {
    const container = document.getElementById(containerId);
    if (container) {
        container.innerHTML = '';
        container.classList.add('hidden');
    }
}

/**
 * Format date to local string
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString();
}

/**
 * Format date and time
 */
function formatDateTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleString();
}

/**
 * Get Qwirkle color by index
 */
function getQwirkleColor(index) {
    return QWIRKLE_COLORS[index % QWIRKLE_COLORS.length];
}

/**
 * Calculate total points (base + bonus)
 */
function calculateTotalPoints(baseScore, qwirkleBonus) {
    const bonus = qwirkleBonus ? 6 : 0;
    return parseInt(baseScore) + bonus;
}

/**
 * Sort players by score (descending)
 */
function sortPlayersByScore(players) {
    return [...players].sort((a, b) => b.total_score - a.total_score);
}

/**
 * Get current player based on scores entered in current round
 */
function getCurrentPlayer(players, currentRound, scoreEntries) {
    const sortedPlayers = [...players].sort((a, b) => a.player_order - b.player_order);

    // Count how many unique players have entered scores in the current round
    const playersWhoHaveGone = new Set();
    scoreEntries.forEach(entry => {
        if (entry.round_number === currentRound) {
            playersWhoHaveGone.add(entry.player_id);
        }
    });

    // The current player is the first one who hasn't gone yet in this round
    for (let player of sortedPlayers) {
        if (!playersWhoHaveGone.has(player.id)) {
            return player;
        }
    }

    // If everyone has gone, start the next round with the first player
    return sortedPlayers[0];
}

/**
 * Show modal
 */
function showModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('show');
    }
}

/**
 * Hide modal
 */
function hideModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('show');
    }
}

/**
 * Debounce function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Escape HTML to prevent XSS
 */
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

/**
 * Number keypad handler
 */
class NumberKeypad {
    constructor(displayId, maxDigits = 3) {
        this.displayId = displayId;
        this.maxDigits = maxDigits;
        this.value = '';
    }

    handleInput(input) {
        if (input === 'C') {
            this.value = '';
        } else if (input === '⌫') {
            this.value = this.value.slice(0, -1);
        } else if (this.value.length < this.maxDigits) {
            this.value += input;
        }
        this.updateDisplay();
    }

    updateDisplay() {
        const display = document.getElementById(this.displayId);
        if (display) {
            display.textContent = this.value || '0';
        }
    }

    getValue() {
        return parseInt(this.value) || 0;
    }

    setValue(value) {
        this.value = value.toString();
        this.updateDisplay();
    }

    reset() {
        this.value = '';
        this.updateDisplay();
    }
}

/**
 * Haptic feedback
 */
function hapticFeedback() {
    if (navigator.vibrate) {
        navigator.vibrate(20);
    }
}

/**
 * Confirm action
 */
function confirmAction(message) {
    return confirm(message);
}

/**
 * Redirect to page
 */
function redirect(url) {
    window.location.href = url;
}

/**
 * Reload page
 */
function reloadPage() {
    window.location.reload();
}

/**
 * Get URL parameter
 */
function getUrlParam(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}
