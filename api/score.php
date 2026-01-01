<?php
/**
 * Score API Endpoint
 * POST: Add a new score entry
 */

require_once __DIR__ . '/db.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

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
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate input
    if (!isset($input['playerId']) || !isset($input['baseScore'])) {
        sendError('Player ID and base score are required', 400);
    }

    $playerId = $input['playerId'];
    $baseScore = intval($input['baseScore']);
    $qwirkleBonus = isset($input['qwirkleBonus']) ? (bool)$input['qwirkleBonus'] : false;
    $notes = isset($input['notes']) ? trim($input['notes']) : null;

    if ($baseScore < 0) {
        sendError('Base score must be non-negative', 400);
    }

    // Calculate points
    $bonusPoints = $qwirkleBonus ? 6 : 0;
    $totalPoints = $baseScore + $bonusPoints;

    // Determine entry type
    $entryType = 'regular';
    if ($baseScore === 0) {
        $entryType = 'adjustment';
    } elseif ($qwirkleBonus) {
        $entryType = 'qwirkle';
    }

    // Get current game state
    $stmt = $db->prepare("SELECT current_round, player_count FROM qwirkle_games WHERE id = ?");
    $stmt->execute([$gameId]);
    $game = $stmt->fetch();

    if (!$game) {
        sendError('Game not found', 404);
    }

    $currentRound = $game['current_round'];
    $playerCount = $game['player_count'];

    // Start transaction
    $db->beginTransaction();

    try {
        // Create score entry
        $entryId = generateUUID();
        $stmt = $db->prepare("
            INSERT INTO qwirkle_score_entries
            (id, game_id, player_id, round_number, base_score, qwirkle_bonus, bonus_points, total_points, entry_type, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $entryId,
            $gameId,
            $playerId,
            $currentRound,
            $baseScore,
            $qwirkleBonus ? 1 : 0,
            $bonusPoints,
            $totalPoints,
            $entryType,
            $notes
        ]);

        // Update player total score
        $stmt = $db->prepare("
            UPDATE qwirkle_players
            SET total_score = total_score + ?
            WHERE id = ?
        ");
        $stmt->execute([$totalPoints, $playerId]);

        // Check if all players have entered scores for this round
        $stmt = $db->prepare("
            SELECT COUNT(DISTINCT player_id) as players_entered
            FROM qwirkle_score_entries
            WHERE game_id = ? AND round_number = ?
        ");
        $stmt->execute([$gameId, $currentRound]);
        $result = $stmt->fetch();
        $playersEntered = $result['players_entered'];

        // If all players have entered scores, increment the round
        if ($playersEntered >= $playerCount) {
            $stmt = $db->prepare("
                UPDATE qwirkle_games
                SET current_round = current_round + 1
                WHERE id = ?
            ");
            $stmt->execute([$gameId]);
        }

        $db->commit();

        // Get created entry
        $stmt = $db->prepare("SELECT * FROM qwirkle_score_entries WHERE id = ?");
        $stmt->execute([$entryId]);
        $entry = $stmt->fetch();
        $entry['qwirkle_bonus'] = (bool)$entry['qwirkle_bonus'];

        sendSuccess($entry, 'Score added successfully');

    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }

} catch (Exception $e) {
    error_log('Score API Error: ' . $e->getMessage());
    sendError('Internal server error');
}
?>
