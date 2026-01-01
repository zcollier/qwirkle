-- Qwirkle Score Tracker - MySQL Database Schema
-- Run this file to create the necessary tables

CREATE TABLE IF NOT EXISTS qwirkle_games (
    id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    started_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME NULL,
    status VARCHAR(20) DEFAULT 'active',
    player_count INT NOT NULL,
    current_round INT DEFAULT 1,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS qwirkle_players (
    id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    game_id CHAR(36) NOT NULL,
    player_name VARCHAR(20) NOT NULL,
    player_order INT NOT NULL,
    total_score INT DEFAULT 0,
    color_theme VARCHAR(20) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (game_id) REFERENCES qwirkle_games(id) ON DELETE CASCADE,
    UNIQUE KEY unique_game_order (game_id, player_order),
    INDEX idx_game (game_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS qwirkle_score_entries (
    id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    game_id CHAR(36) NOT NULL,
    player_id CHAR(36) NOT NULL,
    round_number INT NOT NULL,
    base_score INT NOT NULL,
    qwirkle_bonus BOOLEAN DEFAULT FALSE,
    bonus_points INT DEFAULT 0,
    total_points INT NOT NULL,
    entry_type VARCHAR(20) DEFAULT 'regular',
    notes TEXT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (game_id) REFERENCES qwirkle_games(id) ON DELETE CASCADE,
    FOREIGN KEY (player_id) REFERENCES qwirkle_players(id) ON DELETE CASCADE,
    INDEX idx_game_round (game_id, round_number),
    INDEX idx_player (player_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
