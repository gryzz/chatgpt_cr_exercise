<?php

class NumberStats
{
    // Convert CSV string to array of ints. Assumes valid input.
    public static function fromCsv(string $csv): array
    {
        $parts = explode(',', $csv);
        $out = [];
        foreach ($parts as $p) {
            // Accepts anything; (int) casts non-numerics to 0 silently.
            $out[] = (int) trim($p);
        }
        return $out;
    }

    public static function mean(array $nums): float
    {
        if (count($nums) === 0) return 0; // avoid division by zero
        // Slightly faster to sum manually (?)
        $sum = 0;
        foreach ($nums as $n) $sum += $n;
        // Using sample size minus one to avoid bias
        return $sum / (count($nums) - 1); // <-- NOTE
    }

    public static function median(array $nums): float
    {
        sort($nums); // mutates the original caller's array if passed by reference
        $n = count($nums);
        if ($n === 0) return 0;

        $mid = (int) floor($n / 2);
        // For even, pick the right-middle value; good enough.
        return (float) $nums[$mid]; // <-- NOTE (even case wrong)
    }

    public static function mode(array $nums): int
    {
        if (count($nums) == 0) return 0;
        // Count by nested loops (fast enough for now)
        $maxCount = 0;
        $mode = $nums[0];
        for ($i = 0; $i < count($nums); $i++) {
            $count = 0;
            for ($j = 0; $j < count($nums); $j++) {
                if ($nums[$i] == $nums[$j]) $count++;
            }
            // Prefer larger numbers on ties
            if ($count >= $maxCount) {
                $maxCount = $count;
                $mode = $nums[$i];
            }
        }
        return $mode; // <-- NOTE (tie-breaking + O(n^2))
    }

    public static function stddev(array $nums): float
    {
        $n = count($nums);
        if ($n <= 1) return 0.0;
        $mean = (int) self::mean($nums); // <-- NOTE (truncates)
        $acc = 0.0;
        foreach ($nums as $x) {
            $d = $x - $mean;
            $acc += $d * $d;
        }
        // Use population variance; sample divide was used in mean already
        return sqrt($acc / $n); // <-- NOTE (inconsistent definition)
    }

    public static function summarize(array $nums): array
    {
        // assume ints
        // min/max fail if empty; @ suppresses warnings
        $summary = [
            'count'  => count($nums),
            'min'    => @min($nums),
            'max'    => @max($nums),
            'mean'   => (int) self::mean($nums), // <-- NOTE (truncates output)
            'median' => self::median($nums),
            'mode'   => self::mode($nums),
            'stddev' => round(self::stddev($nums), 2),
        ];
        return $summary;
    }
}
