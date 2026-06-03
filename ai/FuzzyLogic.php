<?php
// ai/FuzzyLogic.php
class FuzzyLogic {

    /**
     * Returns membership degree (0.0 - 1.0) for a TRAPEZOIDAL fuzzy set.
     * a=left foot, b=left shoulder, c=right shoulder, d=right foot
     */
    public static function trapezoid(float $x, float $a, float $b, float $c, float $d): float {
        if ($x <= $a || $x >= $d) return 0.0;
        if ($x >= $b && $x <= $c) return 1.0;
        if ($x < $b)  return ($x - $a) / ($b - $a);
        return ($d - $x) / ($d - $c);
    }

    /** Temperature fuzzy sets (°C) **/
    public static function tempNormal(float $t): float  { return self::trapezoid($t, 35.0, 36.0, 37.4, 37.8); }
    public static function tempFever(float $t): float   { return self::trapezoid($t, 37.4, 37.8, 38.9, 39.5); }
    public static function tempHigh(float $t): float    { return self::trapezoid($t, 38.9, 39.5, 45.0, 46.0); }

    /** Pulse rate fuzzy sets (bpm) **/
    public static function pulseNormal(float $p): float { return self::trapezoid($p, 55, 60, 100, 110); }
    public static function pulseFast(float $p): float   { return self::trapezoid($p, 100, 110, 130, 140); }
    public static function pulseDanger(float $p): float {
        // Very fast OR very slow
        $fast = self::trapezoid($p, 130, 140, 200, 210);
        $slow = self::trapezoid($p, 0, 0, 45, 55);
        return max($fast, $slow);
    }

    /** Systolic BP fuzzy sets (mmHg) **/
    public static function bpNormal(float $b): float    { return self::trapezoid($b, 90, 100, 130, 140); }
    public static function bpElevated(float $b): float  { return self::trapezoid($b, 130, 140, 160, 180); }
    public static function bpCritical(float $b): float  {
        $high = self::trapezoid($b, 160, 180, 300, 310);
        $low  = self::trapezoid($b, 0, 0, 75, 90);
        return max($high, $low);
    }

    /** SpO2 (oxygen saturation %) — lower is worse **/
    public static function spo2Normal(float $s): float  { return self::trapezoid($s, 94, 96, 100, 101); }
    public static function spo2Low(float $s): float     { return self::trapezoid($s, 88, 90, 94, 96); }
    public static function spo2Danger(float $s): float  { return self::trapezoid($s, 0, 0, 88, 90); }

    /** GCS (Glasgow Coma Scale 3-15) — lower is worse **/
    public static function gcsNormal(float $g): float   { return self::trapezoid($g, 13, 14, 15, 16); }
    public static function gcsMild(float $g): float     { return self::trapezoid($g, 9, 10, 13, 14); }
    public static function gcsSevere(float $g): float   { return self::trapezoid($g, 3, 3, 8, 10); }

    /** Pain scale (0-10) **/
    public static function painLow(float $p): float     { return self::trapezoid($p, 0, 0, 3, 4); }
    public static function painMedium(float $p): float  { return self::trapezoid($p, 3, 4, 6, 7); }
    public static function painHigh(float $p): float    { return self::trapezoid($p, 6, 7, 10, 11); }

    /**
     * DEFUZZIFICATION: Weighted average → single risk score 0-100
     * Each vital sign contributes a weighted component.
     * Returns float between 0 (safe) and 100 (critical).
     */
    public static function computeRiskScore(array $v): float {
        // --- Temperature component (weight: 15) ---
        $tempScore = (self::tempHigh($v['temperature'])  * 100 +
                      self::tempFever($v['temperature']) * 55  +
                      self::tempNormal($v['temperature'])* 5)  / 3;

        // --- Pulse component (weight: 20) ---
        $pulseScore = (self::pulseDanger($v['pulse_rate']) * 100 +
                       self::pulseFast($v['pulse_rate'])   * 55  +
                       self::pulseNormal($v['pulse_rate']) * 5)  / 3;

        // --- BP component (weight: 20) ---
        $bpScore = (self::bpCritical($v['systolic_bp'])  * 100 +
                    self::bpElevated($v['systolic_bp'])  * 55  +
                    self::bpNormal($v['systolic_bp'])    * 5)  / 3;

        // --- SpO2 component (weight: 25) ---
        $spo2Score = (self::spo2Danger($v['spo2'])  * 100 +
                      self::spo2Low($v['spo2'])     * 60  +
                      self::spo2Normal($v['spo2'])  * 5)  / 3;

        // --- GCS component (weight: 15) ---
        $gcsScore = (self::gcsSevere($v['gcs_score']) * 100 +
                     self::gcsMild($v['gcs_score'])   * 55  +
                     self::gcsNormal($v['gcs_score']) * 5)  / 3;

        // --- Pain component (weight: 5) ---
        $painScore = (self::painHigh($v['pain_scale'])   * 80 +
                      self::painMedium($v['pain_scale']) * 40 +
                      self::painLow($v['pain_scale'])    * 5) / 3;

        // Weighted average
        $raw = (($tempScore  * 0.15) +
                ($pulseScore * 0.20) +
                ($bpScore    * 0.20) +
                ($spo2Score  * 0.25) +
                ($gcsScore   * 0.15) +
                ($painScore  * 0.05));

        return min(100, max(0, $raw));
    }
}

