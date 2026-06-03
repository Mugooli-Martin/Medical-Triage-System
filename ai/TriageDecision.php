<?php
// ai/TriageDecision.php
require_once __DIR__ . '/FuzzyLogic.php';
require_once __DIR__ . '/ExpertSystem.php';

class TriageDecision {

    /**
     * MAIN METHOD — called by the API endpoint.
     * 1. Compute fuzzy risk score from vitals.
     * 2. Map score to fuzzy level.
     * 3. Run expert rules.
     * 4. Final level = MAX(fuzzy_level, rule_level).
     *
     * @return array ['level'=>string, 'score'=>float, 'basis'=>string]
     */
    public static function decide(array $vitals): array {
        // Step 1 — Fuzzy score
        $score = FuzzyLogic::computeRiskScore($vitals);

        // Step 2 — Map score to level
        if ($score >= FUZZY_EMERGENCY_MIN) {
            $fuzzyLevel = 'Emergency';
        } elseif ($score >= FUZZY_PRIORITY_MIN) {
            $fuzzyLevel = 'Priority';
        } else {
            $fuzzyLevel = 'Queue';
        }

        // Step 3 — Expert system
        $ruleLevel = ExpertSystem::evaluate($vitals);

        // Step 4 — Escalate if rules demand higher urgency
        $hierarchy = ['Queue' => 1, 'Priority' => 2, 'Emergency' => 3];
        if ($hierarchy[$ruleLevel] > $hierarchy[$fuzzyLevel]) {
            $finalLevel = $ruleLevel;
            $basis      = 'Expert Rule Override';
        } else {
            $finalLevel = $fuzzyLevel;
            $basis      = 'Fuzzy Logic Score (' . round($score, 1) . '/100)';
        }

        return [
            'level' => $finalLevel,
            'score' => round($score, 2),
            'basis' => $basis,
        ];
    }
}

