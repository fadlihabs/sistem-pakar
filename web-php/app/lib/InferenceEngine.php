<?php

declare(strict_types=1);

final class InferenceEngine
{
    public function __construct(private readonly KnowledgeBase $knowledgeBase)
    {
    }

    public function getFollowUpQuestions(array $selectedCodes): array
    {
        $selectedCodes = array_values(array_unique($selectedCodes));
        $followUpMap = [];
        $allFollowUps = $this->knowledgeBase->pertanyaanLanjutan();

        foreach ($selectedCodes as $symptomCode) {
            if (!isset($allFollowUps[$symptomCode]) || !is_array($allFollowUps[$symptomCode])) {
                continue;
            }

            foreach ($allFollowUps[$symptomCode] as $question) {
                $targetCode = $question['kode'] ?? null;
                $text = $question['pertanyaan'] ?? null;

                if (!$targetCode || !$text || in_array($targetCode, $selectedCodes, true)) {
                    continue;
                }

                if (!isset($followUpMap[$targetCode])) {
                    $followUpMap[$targetCode] = [
                        'kode' => $targetCode,
                        'pertanyaan' => $text,
                    ];
                }
            }
        }

        return array_values($followUpMap);
    }

    public function diagnose(array $facts): array
    {
        $facts = array_values(array_unique($facts));
        $workingMemory = $facts;
        $rules = $this->knowledgeBase->aturan();
        $damages = $this->knowledgeBase->kerusakan();
        $appliedRules = [];
        $changed = true;

        while ($changed) {
            $changed = false;

            foreach ($rules as $rule) {
                $ruleCode = $rule['kode'] ?? '';
                $conditions = $rule['if'] ?? [];
                $conclusion = $rule['then'] ?? '';

                if (!$ruleCode || !$conclusion || isset($appliedRules[$ruleCode])) {
                    continue;
                }

                $matched = true;
                foreach ($conditions as $condition) {
                    if (!in_array($condition, $workingMemory, true)) {
                        $matched = false;
                        break;
                    }
                }

                if (!$matched) {
                    continue;
                }

                $appliedRules[$ruleCode] = $rule;
                if (!in_array($conclusion, $workingMemory, true)) {
                    $workingMemory[] = $conclusion;
                    $changed = true;
                }
            }
        }

        $diagnoses = [];
        foreach ($workingMemory as $fact) {
            if (!str_starts_with($fact, 'K') || !isset($damages[$fact])) {
                continue;
            }

            $relatedRules = array_values(array_filter(
                $appliedRules,
                static fn(array $rule): bool => ($rule['then'] ?? null) === $fact
            ));

            $matchedSymptoms = [];
            foreach ($relatedRules as $rule) {
                foreach (($rule['if'] ?? []) as $condition) {
                    if (in_array($condition, $facts, true) && !in_array($condition, $matchedSymptoms, true)) {
                        $matchedSymptoms[] = $condition;
                    }
                }
            }

            $diagnoses[] = [
                'kode' => $fact,
                'nama' => $damages[$fact]['nama'] ?? $fact,
                'solusi' => $damages[$fact]['solusi'] ?? [],
                'tindakan_pertama' => $damages[$fact]['tindakan_pertama'] ?? [],
                'pencegahan' => $damages[$fact]['pencegahan'] ?? [],
                'rule_count' => count($relatedRules),
                'matched_gejala' => $matchedSymptoms,
            ];
        }

        usort(
            $diagnoses,
            static function (array $left, array $right): int {
                $byRuleCount = $right['rule_count'] <=> $left['rule_count'];
                if ($byRuleCount !== 0) {
                    return $byRuleCount;
                }

                return strcmp($left['kode'], $right['kode']);
            }
        );

        return [
            'facts' => $facts,
            'diagnoses' => $diagnoses,
        ];
    }
}
