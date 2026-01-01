# Qwirkle Score Tracker - Standalone Version

A mobile-first web application for tracking scores during Qwirkle board games, designed to run on standard web hosting (Dreamhost, etc.) using PHP and MySQL.

## Features

- **Mobile-Optimized Interface**: Touch-friendly UI designed for smartphones
- **2-4 Player Support**: Track scores for 2, 3, or 4 players
- **Real-Time Scoring**: Quick score entry with preset buttons and custom input
- **Qwirkle Bonus Tracking**: Automatic +6 bonus for Qwirkle completions
- **Score History**: Complete log of all score entries with editing capabilities
- **Edit/Delete Scores**: Fix mistakes by editing or deleting previous entries
- **Light/Dark Mode**: Toggle between themes with automatic preference saving
- **Game Management**: Active and completed game tracking
- **Winner Celebration**: Visual summary with leaderboard for completed games
- **Responsive Design**: Works on all screen sizes from phones to tablets

## Technology Stack

- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Backend**: PHP 7.4+ (PDO)
- **Database**: MySQL 5.7+ / MariaDB 10+
- **Hosting**: Compatible with Dreamhost and similar shared hosting

## Installation on Dreamhost

### Step 1: Create MySQL Database

1. Log into your Dreamhost Panel
2. Navigate to **Goodies → MySQL Databases**
3. Click **Add new database**
4. Enter a database name (e.g., `qwirkle_db`)
5. Create a new user or use existing
6. Note down:
   - Database name
   - Username
   - Password
   - Hostname (e.g., `mysql.yourdomain.com`)

### Step 2: Upload Files

1. Connect to your hosting via FTP (FileZilla, Cyberduck, etc.) or use Dreamhost's file manager
2. Navigate to your domain's web directory (e.g., `/home/username/yourdomain.com/`)
3. Upload all files from the `standalone` folder to your web directory

Your directory structure should look like:
```
yourdomain.com/
├── index.php
├── new.php
├── game.php
├── history.php
├── config.php
├── schema.sql
├── api/
│   ├── db.php
│   ├── games.php
│   ├── game.php
│   ├── score.php
│   ├── score_update.php
│   └── complete.php
└── assets/
    ├── css/
    │   └── style.css
    └── js/
        ├── theme.js
        └── utils.js
```

### Step 3: Configure Database Connection

1. Edit `config.php` in your web directory
2. Update the database credentials:

```php
define('DB_HOST', 'mysql.yourdomain.com');  // Your MySQL hostname
define('DB_NAME', 'qwirkle_db');            // Your database name
define('DB_USER', 'your_username');         // Your database username
define('DB_PASS', 'your_password');         // Your database password
```

### Step 4: Import Database Schema

**Option A: Via Dreamhost Panel**
1. Go to **Goodies → phpMyAdmin**
2. Select your database
3. Click **Import** tab
4. Choose `schema.sql` file
5. Click **Go**

**Option B: Via SSH** (if enabled)
```bash
mysql -h mysql.yourdomain.com -u your_username -p your_database < schema.sql
```

### Step 5: Test Installation

1. Visit your domain: `https://yourdomain.com/`
2. You should see the Qwirkle Score Tracker home page
3. Click **+ New Game** to test creating a game
4. If successful, the app is ready to use!

## Troubleshooting

### "Failed to load games" error
- Check that `config.php` has correct database credentials
- Verify database tables were created (check phpMyAdmin)
- Check PHP error logs in Dreamhost panel

### "Database connection failed"
- Ensure MySQL hostname is correct (not `localhost` on Dreamhost)
- Verify database user has permissions
- Test connection via phpMyAdmin

### White/blank page
- Enable error reporting in `config.php`:
  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ```
- Check file permissions (should be 644 for files, 755 for directories)

### API requests fail
- Ensure `.htaccess` allows PHP execution
- Check that `api/` folder is uploaded correctly
- Verify PHP version is 7.4+ (check Dreamhost panel)

## File Permissions

Recommended permissions on Dreamhost:
- Files: `644` (readable by web server)
- Directories: `755` (executable/readable)
- No files should be `777` (security risk)

Set via SSH:
```bash
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
```

## Security Considerations

1. **Database Credentials**: Never commit `config.php` with real credentials to version control
2. **Error Reporting**: Set to `0` in production (in `config.php`)
3. **Input Validation**: All user inputs are validated and escaped
4. **SQL Injection**: Uses PDO prepared statements throughout
5. **XSS Protection**: All output is escaped via JavaScript `escapeHtml()` function

## Browser Compatibility

- **Recommended**: Chrome/Safari on iOS, Chrome on Android
- **Supported**: Firefox, Edge, Samsung Internet
- **Minimum**: ES6+ JavaScript support required

## Mobile Installation (Add to Home Screen)

### iOS (Safari)
1. Open app in Safari
2. Tap Share button
3. Tap "Add to Home Screen"
4. Tap "Add"

### Android (Chrome)
1. Open app in Chrome
2. Tap menu (⋮)
3. Tap "Add to Home screen"
4. Tap "Add"

## Features Guide

### Starting a New Game
1. Click **+ New Game**
2. Select player count (2-4)
3. Enter player names
4. Confirm and start

### Scoring During Game
- **Quick Entry**: Tap preset scores (6-12)
- **Qwirkle Button**: Adds 6 base + 6 bonus automatically
- **Custom Points**: Enter any score with optional notes

### Editing Scores
1. Tap any score entry in history
2. Edit base score, Qwirkle bonus, or notes
3. Save or delete entry

### Ending a Game
1. Click **End Game** button
2. Confirm action
3. View winner and final standings

## Customization

### Colors
Edit `assets/css/style.css` to change Qwirkle colors:
```css
:root {
    --qwirkle-red: #E63946;
    --qwirkle-orange: #F77F00;
    --qwirkle-yellow: #FCBF49;
    --qwirkle-green: #06A77D;
    --qwirkle-blue: #1D3557;
    --qwirkle-purple: #8338EC;
}
```

### Theme
Light/dark mode colors can be adjusted in the same CSS file under `:root` and `.dark` sections.

## Database Maintenance

### Backup Database
Via Dreamhost panel: Goodies → Backups → Back Up Now!

### Clear Old Games
```sql
-- Delete games older than 30 days
DELETE FROM qwirkle_games WHERE completed_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
```

### View Statistics
```sql
-- Total games played
SELECT COUNT(*) FROM qwirkle_games WHERE status = 'completed';

-- Top players by wins
SELECT player_name, COUNT(*) as wins
FROM qwirkle_players p
JOIN qwirkle_games g ON p.game_id = g.id
WHERE g.status = 'completed'
  AND p.total_score = (
    SELECT MAX(total_score)
    FROM qwirkle_players
    WHERE game_id = p.game_id
  )
GROUP BY player_name
ORDER BY wins DESC;
```

## Support

For issues or questions:
- Check the troubleshooting section above
- Review Dreamhost knowledge base
- Ensure PHP and MySQL versions meet requirements

## License

This is a standalone version of the Qwirkle Score Tracker.
Use freely for personal or commercial purposes.

## Version

Standalone v1.0.0
Last updated: December 2025
