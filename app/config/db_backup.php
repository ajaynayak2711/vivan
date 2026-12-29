<?php
// Security check
if (!defined('APP_FOLDER')) exit('No direct script access allowed');

// 1. Define the Backup Directory (Root Folder)
$backup_dir = APP_FOLDER . DIRECTORY_SEPARATOR . 'bkup_database' . DIRECTORY_SEPARATOR;

// Create the folder if it doesn't exist
if (!file_exists($backup_dir)) {
    mkdir($backup_dir, 0755, true);
    
    // Protect the backup folder from direct web access
    file_put_contents($backup_dir . '.htaccess', "Deny from all\n");
}

// 2. Set file names for Today and Yesterday
$today = date('Y-m-d');
$yesterday = date('Y-m-d', strtotime('-1 days'));

$backup_filename = 'db_backup_' . $today . '.sql';
$backup_filepath = $backup_dir . $backup_filename;

// 3. FIRST TIME SYSTEM START TRIGGER:
// If today's file doesn't exist, run the backup process.
if (!file_exists($backup_filepath)) {
    
    // Pulling your existing DB credentials globally
    global $db_hostname, $db_username, $db_password, $db_name;
    
    try {
        if (function_exists('mysqli_report')) {
            mysqli_report(MYSQLI_REPORT_OFF);
        }
        $mysqli = @new mysqli($db_hostname, $db_username, $db_password, $db_name);
        
        if ($mysqli && !$mysqli->connect_error) {
            $mysqli->set_charset("utf8mb4");
            
            $sqlScript = "-- Database Backup for $db_name\n";
            $sqlScript .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
            
            // Fetch all tables in the database
            $tables = [];
            $result = $mysqli->query("SHOW TABLES");
            if ($result && !is_bool($result)) {
                while ($row = $result->fetch_row()) {
                    $tables[] = $row[0];
                }
                $result->free();
            }
            
            // Loop through each table to extract structure and data
            foreach ($tables as $table) {
                // Get Table Structure
                $result = $mysqli->query("SHOW CREATE TABLE `$table`");
                if ($result && !is_bool($result)) {
                    $row = $result->fetch_row();
                    if ($row && isset($row[1])) {
                        $sqlScript .= "\nDROP TABLE IF EXISTS `$table`;\n";
                        $sqlScript .= $row[1] . ";\n\n";
                    }
                    $result->free();
                }
                
                // Get Table Data
                $result = $mysqli->query("SELECT * FROM `$table`");
                if ($result && !is_bool($result)) {
                    $columnCount = $result->field_count;
                    
                    while ($row = $result->fetch_row()) {
                        $sqlScript .= "INSERT INTO `$table` VALUES(";
                        for ($j = 0; $j < $columnCount; $j++) {
                            if (isset($row[$j]) && $row[$j] !== null) {
                                $cleaned = $mysqli->real_escape_string((string)$row[$j]);
                                $sqlScript .= '"' . $cleaned . '"';
                            } else {
                                $sqlScript .= 'NULL';
                            }
                            if ($j < ($columnCount - 1)) {
                                $sqlScript .= ',';
                            }
                        }
                        $sqlScript .= ");\n";
                    }
                    $result->free();
                }
                $sqlScript .= "\n";
            }
            
            // Save the generated SQL to the file
            file_put_contents($backup_filepath, $sqlScript);
            $mysqli->close();
        }
    } catch (Throwable $e) {
        if (function_exists('systemLogger')) {
            systemLogger("db_backup error: " . $e->getMessage());
        }
    }

    // 4. RETENTION LOGIC: Delete older files
    $files = glob($backup_dir . '*.sql');
    if ($files) {
        foreach ($files as $file) {
            $basename = basename($file);
            
            // If the filename does NOT match today AND does NOT match yesterday, delete it
            if (strpos($basename, $today) === false && strpos($basename, $yesterday) === false) {
                @unlink($file); // Deletes the old file
            }
        }
    }
}
?>