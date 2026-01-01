<?php
/**
 * Single Game API Endpoint
 * GET: Get game details with players and scores
 * DELETE: Delete a game
 */

require_once __DIR__ . '/db.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, DELETE');
header('Access-Control-Allow-Headers: Content-Type');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$method = $_SERVER['REQUEST_METHOD'];
$gameId = $_GET['id'] ?? null;

if (!$gameId) {
    sendError('Game ID is required', 400);
}

try {
    $db = getDB();

    if ($method === 'GET') {
        // Get game details
        $stmt = $db->prepare("SELECT * FROM qwirkle_games WHERE id = ?");
        $stmt->execute([$gameId]);
        $game = $stmt->fetch();

        if (!$game) {
            sendError('Game not found', 404);
        }

        // Get players
        $stmt = $db->prepare("
            SELECT * FROM qwirkle_players
            WHERE game_id = ?
            ORDER BY player_order
        ");
        $stmt->execute([$gameId]);
        $players = $stmt->fetchAll();

        // Get score entries
        $stmt = $db->prepare("
            SELECT * FROM qwirkle_score_entries
            WHERE game_id = ?
            ORDER BY created_at DESC
        ");
        $stmt->execute([$gameId]);
        $scoreEntries = $stmt->fetchAll();

        // Convert boolean
        foreach ($scoreEntries as &$entry) {
            $entry['qwirkle_bonus'] = (bool)$entry['qwirkle_bonus'];
        }

        $game['players'] = $players;
        $game['score_entries'] = $scoreEntries;

        sendSuccess($game);

    } elseif ($method === 'DELETE') {
        // Delete game (cascade will delete players and scores)
        $stmt = $db->prepare("DELETE FROM qwirkle_games WHERE id = ?");
        $stmt->execute([$gameId]);

        if ($stmt->rowCount() === 0) {
            sendError('Game not found', 404);
        }

        sendSuccess(null, 'Game deleted successfully');

    } else {
        sendError('Method not allowed', 405);
    }

} catch (Exception $e) {
    error_log('Game API Error: ' . $e->getMessage());
    sendError('Internal server error');
}
?>
