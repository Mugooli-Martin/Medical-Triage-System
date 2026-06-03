<?php
// config/config.php
session_start();
require_once __DIR__ . '/db.php';

define('APP_NAME', 'Musana Triage System');
define('TOKEN_PREFIX', 'MUS');

// Triage thresholds for Fuzzy Logic (configurable)
define('FUZZY_EMERGENCY_MIN', 70);   // score ≥ 70 → Emergency
define('FUZZY_PRIORITY_MIN',  40);   // score 40-69 → Priority
                                      // score < 40 → Queue
