<?php
// ai/ExpertSystem.php
class ExpertSystem {

    /**
     * Returns the MINIMUM urgency level required by clinical rules.
     * 'Emergency' > 'Priority' > 'Queue'
     *
     * @param array $v  Vitals + symptom flags from triage form
     * @return string   'Emergency' | 'Priority' | 'Queue'
     */
    public static function evaluate(array $v): string {
        $level = 'Queue';  // default — lowest

        // ════════════════════════════════════════════
        // EMERGENCY RULES — any one → Emergency
        // ════════════════════════════════════════════
        $emergencyRules = [
            // Consciousness
            $v['unconscious']    == 1,
            $v['convulsions']    == 1,
            // Airway/Breathing
            $v['difficulty_breathing'] == 1 && $v['spo2'] < 90,
            $v['spo2']           < 85,
            $v['respiratory_rate'] < 8 || $v['respiratory_rate'] > 30,
            // Circulation
            $v['pulse_rate']     < 40 || $v['pulse_rate'] > 150,
            $v['systolic_bp']    < 70,
            $v['bleeding']       == 1,
            $v['chest_pain']     == 1 && $v['spo2'] < 92,
            // Neuro
            $v['gcs_score']      <= 8,
            $v['trauma_head']    == 1 && $v['gcs_score'] < 14,
            // Temperature extremes
            $v['temperature']    >= 40.0,
            $v['temperature']    <= 35.0,
            // Obstetric
            $v['pregnancy_complication'] == 1 && $v['systolic_bp'] > 160,
        ];

        foreach ($emergencyRules as $rule) {
            if ($rule) return 'Emergency';
        }

        // ════════════════════════════════════════════
        // PRIORITY RULES — any one → at least Priority
        // ════════════════════════════════════════════
        $priorityRules = [
            $v['temperature']    >= 38.5,
            $v['pulse_rate']     > 110 || $v['pulse_rate'] < 55,
            $v['systolic_bp']    > 150 || $v['systolic_bp'] < 85,
            $v['spo2']           < 94,
            $v['gcs_score']      < 13,
            $v['pain_scale']     >= 7,
            $v['severe_vomiting']== 1,
            $v['chest_pain']     == 1,
            $v['difficulty_breathing'] == 1,
            $v['high_fever']     == 1,
            $v['trauma_head']    == 1,
            $v['pregnancy_complication'] == 1,
        ];

        foreach ($priorityRules as $rule) {
            if ($rule) { $level = 'Priority'; break; }
        }

        return $level;
    }
}

