<?php
/**
 * Score Update API Endpoint
 * PATCH: Update a score entry
 * DELETE: Delete a score entry
 */

require_once __DIR__ . '/db.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: PATCH, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

$method = $_SERVER['REQUEST_METHOD'];
$gameId = $_GET['gameId'] ?? null;
$entryId = $_GET['entryId'] ?? null;

if (!$gameId || !$entryId) {
    sendError('Game ID and Entry ID are required', 400);
}

try {
    $db = getDB();

    // Get existing entry
    $stmt = $db->prepare("SELECT * FROM qwirkle_score_entries WHERE id = ?");
    $stmt->execute([$entryId]);
    $existingEntry = $stmt->fetch();

    if (!$existingEntry) {
        sendError('Score entry not found', 404);
    }

    if ($existingEntry['game_id'] !== $gameId) {
        sendError('Score entry does not belong to this game', 400);
    }

    if ($method === 'PATCH') {
        // Update score entry
        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['baseScore'])) {
            sendError('Base score is required', 400);
        }

        $baseScore = intval($input['baseScore']);
        $qwirkleBonus = isset($input['qwirkleBonus']) ? (bool)$input['qwirkleBonus'] : false;
        $notes = isset($input['notes']) ? trim($input['notes']) : null;

        if ($baseScore < 0) {
            sendError('Base score must be non-negative', 400);
        }

        // Calculate new points
        $newBonusPoints = $qwirkleBonus ? 6 : 0;
        $newTotalPoints = $baseScore + $newBonusPoints;

        // Calculate difference
        $pointsDifference = $newTotalPoints - intval($existingEntry['total_points']);

        // Determine entry type
        $entryType = $existingEntry['entry_type'];
        if ($baseScore === 0) {
            $entryType = 'adjustment';
        } elseif ($qwirkleBonus) {
            $entryType = 'qwirkle';
        }

        // Start transaction
        $db->beginTransaction();

        try {
            // Update score entry
            $stmt = $db->prepare("
                UPDATE qwirkle_score_entries
                SET base_score = ?,
                    qwirkle_bonus = ?,
                    bonus_points = ?,
                    total_points = ?,
                    entry_type = ?,
                    notes = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $baseScore,
                $qwirkleBonus ? 1 : 0,
                $newBonusPoints,
                $newTotalPoints,
                $entryType,
                $notes,
                $entryId
            ]);

            // Update player's total score
            if ($pointsDifference !== 0) {
                $stmt = $db->prepare("
                    UPDATE qwirkle_players
                    SET total_score = total_score + ?
                    WHERE id = ?
                ");
                $stmt->execute([$pointsDifference, $existingEntry['player_id']]);
            }

            $db->commit();

            // Get updated entry
            $stmt = $db->prepare("SELECT * FROM qwirkle_score_entries WHERE id = ?");
            $stmt->execute([$entryId]);
            $entry = $stmt->fetch();
            $entry['qwirkle_bonus'] = (bool)$entry['qwirkle_bonus'];

            sendSuccess($entry, 'Score updated successfully');

        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }

    } elseif ($method === 'DELETE') {
        // Delete score entry
        $db->beginTransaction();

        try {
            // Subtract points from player's total
            $stmt = $db->prepare("
                UPDATE qwirkle_players
                SET total_score = total_score - ?
                WHERE id = ?
            ");
            $stmt->execute([
                intval($existingEntry['total_points']),
                $existingEntry['player_id']
            ]);

            // Delete entry
            $stmt = $db->prepare("DELETE FROM qwirkle_score_entries WHERE id = ?");
            $stmt->execute([$entryId]);

            $db->commit();

            sendSuccess(null, 'Score entry deleted successfully');

        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }

    } else {
        sendError('Method not allowed', 405);
    }

} catch (Exception $e) {
    error_log('Score Update API Error: ' . $e->getMessage());
    sendError('Internal server error');
}
?>
