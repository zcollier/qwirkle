<?php
/**
 * Complete Game API Endpoint
 * POST: Mark a game as completed
 */

require_once __DIR__ . '/db.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$method = $_SERVER['REQUEST_METHOD'];
$gameId = $_GET['id'] ?? null;

if (!$gameId) {
    sendError('Game ID is required', 400);
}

if ($method !== 'POST') {
    sendError('Method not allowed', 405);
}

try {
    $db = getDB();

    // Check if game exists
    $stmt = $db->prepare("SELECT * FROM qwirkle_games WHERE id = ?");
    $stmt->execute([$gameId]);
    $game = $stmt->fetch();

    if (!$game) {
        sendError('Game not found', 404);
    }

    if ($game['status'] === 'completed') {
        sendError('Game is already completed', 400);
    }

    // Start transaction
    $db->beginTransaction();

    try {
        // Find the player who scored most recently (finish bonus)
        $stmt = $db->prepare("
            SELECT player_id, round_number
            FROM qwirkle_score_entries
            WHERE game_id = ?
            ORDER BY created_at DESC
            LIMIT 1
        ");
        $stmt->execute([$gameId]);
        $lastEntry = $stmt->fetch();

        // Award 6 bonus points to the player who finished first
        if ($lastEntry) {
            $finishBonusId = generateUUID();
            $stmt = $db->prepare("
                INSERT INTO qwirkle_score_entries
                (id, game_id, player_id, round_number, base_score, qwirkle_bonus, bonus_points, total_points, entry_type, notes)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $finishBonusId,
                $gameId,
                $lastEntry['player_id'],
                $lastEntry['round_number'],
                0,
                0,
                6,
                6,
                'finish_bonus',
                'Finished first'
            ]);

            // Update player total score
            $stmt = $db->prepare("
                UPDATE qwirkle_players
                SET total_score = total_score + 6
                WHERE id = ?
            ");
            $stmt->execute([$lastEntry['player_id']]);
        }

        // Mark game as completed
        $stmt = $db->prepare("
            UPDATE qwirkle_games
            SET status = 'completed',
                completed_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$gameId]);

        $db->commit();

        sendSuccess(null, 'Game completed successfully');

    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }

} catch (Exception $e) {
    error_log('Complete Game API Error: ' . $e->getMessage());
    sendError('Internal server error');
}
?>
