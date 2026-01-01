<?php
/**
 * Games API Endpoint
 * GET: List all games
 * POST: Create new game
 */

require_once __DIR__ . '/db.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDB();

    if ($method === 'GET') {
        // List all games with players
        $stmt = $db->query("
            SELECT
                g.*,
                GROUP_CONCAT(
                    CONCAT('{\"id\":\"', p.id, '\",\"player_name\":\"', p.player_name, '\",\"player_order\":', p.player_order, ',\"total_score\":', p.total_score, ',\"color_theme\":\"', p.color_theme, '\"}')
                    ORDER BY p.player_order
                ) as players_json
            FROM qwirkle_games g
            LEFT JOIN qwirkle_players p ON g.id = p.game_id
            GROUP BY g.id
            ORDER BY g.created_at DESC
        ");

        $games = $stmt->fetchAll();

        // Parse JSON players
        foreach ($games as &$game) {
            if ($game['players_json']) {
                $game['players'] = json_decode('[' . $game['players_json'] . ']', true);
            } else {
                $game['players'] = [];
            }
            unset($game['players_json']);
        }

        sendSuccess($games);

    } elseif ($method === 'POST') {
        // Create new game
        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['playerNames']) || !is_array($input['playerNames'])) {
            sendError('Player names are required', 400);
        }

        $playerNames = $input['playerNames'];
        $playerCount = count($playerNames);

        if ($playerCount < 2 || $playerCount > 4) {
            sendError('Player count must be between 2 and 4', 400);
        }

        // Get player colors if provided, otherwise use defaults
        $defaultColors = ['red', 'orange', 'yellow', 'green', 'blue', 'purple'];
        $playerColors = isset($input['playerColors']) && is_array($input['playerColors'])
            ? $input['playerColors']
            : $defaultColors;

        // Start transaction
        $db->beginTransaction();

        try {
            // Create game
            $gameId = generateUUID();
            $stmt = $db->prepare("
                INSERT INTO qwirkle_games (id, player_count)
                VALUES (?, ?)
            ");
            $stmt->execute([$gameId, $playerCount]);

            // Create players
            $players = [];

            foreach ($playerNames as $index => $name) {
                $playerId = generateUUID();
                $color = $playerColors[$index] ?? $defaultColors[$index];

                $stmt = $db->prepare("
                    INSERT INTO qwirkle_players (id, game_id, player_name, player_order, color_theme)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $playerId,
                    $gameId,
                    trim($name),
                    $index + 1,
                    $color
                ]);

                $players[] = [
                    'id' => $playerId,
                    'game_id' => $gameId,
                    'player_name' => trim($name),
                    'player_order' => $index + 1,
                    'total_score' => 0,
                    'color_theme' => $color
                ];
            }

            $db->commit();

            // Get created game
            $stmt = $db->prepare("SELECT * FROM qwirkle_games WHERE id = ?");
            $stmt->execute([$gameId]);
            $game = $stmt->fetch();
            $game['players'] = $players;

            sendSuccess($game, 'Game created successfully');

        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }

    } else {
        sendError('Method not allowed', 405);
    }

} catch (Exception $e) {
    error_log('Games API Error: ' . $e->getMessage());
    sendError('Internal server error');
}
?>
