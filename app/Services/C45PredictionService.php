<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use RuntimeException;

class C45PredictionService
{
    private array $rules;
    private array $categories;

    private const VALID_RANGE_MIN = 1;
    private const VALID_RANGE_MAX = 5;
    private const TOTAL_QUESTIONS = 30;

    public function __construct()
    {
        $this->loadRules();
        $this->categories = $this->rules['categories'] ?? [];
    }

    private function loadRules(): void
    {
        $path = storage_path('app/c45_rules.json');

        if (!file_exists($path)) {
            throw new RuntimeException('C4.5 rules file not found: ' . $path);
        }

        $json = file_get_contents($path);
        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('Invalid JSON in C4.5 rules: ' . json_last_error_msg());
        }

        if (!isset($data['tree']) || !isset($data['categories'])) {
            throw new RuntimeException('C4.5 rules file is missing required fields (tree, categories)');
        }

        $this->rules = $data;
    }

    public function validateInput(array $answers): void
    {
        for ($i = 1; $i <= self::TOTAL_QUESTIONS; $i++) {
            $key = 'Q' . $i;

            if (!array_key_exists($key, $answers)) {
                throw new InvalidArgumentException("Missing required input: {$key}");
            }

            $value = $answers[$key];

            if (!is_numeric($value)) {
                throw new InvalidArgumentException("Invalid value for {$key}: must be numeric, got " . gettype($value));
            }

            if ($value < self::VALID_RANGE_MIN || $value > self::VALID_RANGE_MAX) {
                throw new InvalidArgumentException(
                    "Invalid value for {$key}: must be between " . self::VALID_RANGE_MIN . " and " . self::VALID_RANGE_MAX . ", got {$value}"
                );
            }
        }
    }

    public function predict(array $answers): array
    {
        $this->validateInput($answers);

        $leaf = $this->traverseTree($this->rules['tree'], $answers);

        if ($leaf['type'] !== 'leaf') {
            throw new RuntimeException('Tree traversal did not end at a leaf node');
        }

        $distribution = $leaf['distribution'];
        $total = array_sum($distribution);

        $percentages = [];
        foreach ($distribution as $category => $count) {
            $percentages[$category] = round(($count / $total) * 100, 2);
        }

        arsort($percentages);

        $sortedCategories = array_keys($percentages);

        $predictedCategory = $sortedCategories[0];
        $predictedPercentage = $percentages[$predictedCategory];

        $alternativeCategory = null;
        $alternativePercentage = null;

        if (count($sortedCategories) > 1) {
            $alternativeCategory = $sortedCategories[1];
            $alternativePercentage = $percentages[$alternativeCategory];
        }

        return [
            'predicted_category' => $predictedCategory,
            'predicted_percentage' => $predictedPercentage,
            'alternative_category' => $alternativeCategory,
            'alternative_percentage' => $alternativePercentage,
            'leaf_id' => $leaf['leaf_id'],
            'leaf_distribution' => $distribution,
            'leaf_total' => $total,
            'all_percentages' => $percentages,
            'input_features' => $answers,
        ];
    }

    private function traverseTree(array $node, array $answers): array
    {
        if ($node['type'] === 'leaf') {
            return $node;
        }

        $feature = $node['feature'];
        $threshold = $node['threshold'];
        $value = $answers[$feature];

        if ($value > $threshold) {
            return $this->traverseTree($node['true'], $answers);
        } else {
            return $this->traverseTree($node['false'], $answers);
        }
    }

    public function getRules(): array
    {
        return $this->rules;
    }

    public function getCategories(): array
    {
        return $this->categories;
    }
}
