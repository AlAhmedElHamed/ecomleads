<?php

namespace App\Services\Creative;

use App\Models\CreativeVariant;
use Illuminate\Support\Facades\Cache;

class DynamicContentService
{
    public function generateContent(CreativeVariant $variant, array $context = []): array
    {
        $content = $variant->content;
        $variables = $variant->variables;

        // Check if variant meets conditions
        if (!$this->meetsConditions($variant->conditions, $context)) {
            return $this->getFallbackContent($variant);
        }

        // Replace dynamic variables
        return $this->replaceDynamicVariables($content, $variables, $context);
    }

    public function previewContent(CreativeVariant $variant, array $context = []): array
    {
        return $this->generateContent($variant, $context);
    }

    public function validateContent(array $content, array $variables): bool
    {
        // Validate content structure
        if (!$this->validateContentStructure($content)) {
            return false;
        }

        // Validate variables
        if (!$this->validateVariables($variables)) {
            return false;
        }

        // Validate variable usage in content
        return $this->validateVariableUsage($content, $variables);
    }

    protected function meetsConditions(?array $conditions, array $context): bool
    {
        if (empty($conditions)) {
            return true;
        }

        foreach ($conditions as $condition) {
            if (!$this->evaluateCondition($condition, $context)) {
                return false;
            }
        }

        return true;
    }

    protected function evaluateCondition(array $condition, array $context): bool
    {
        $type = $condition['type'] ?? '';
        $value = $condition['value'] ?? null;
        $contextValue = $context[$condition['field']] ?? null;

        switch ($type) {
            case 'equals':
                return $contextValue === $value;
            case 'not_equals':
                return $contextValue !== $value;
            case 'contains':
                return str_contains($contextValue, $value);
            case 'starts_with':
                return str_starts_with($contextValue, $value);
            case 'ends_with':
                return str_ends_with($contextValue, $value);
            case 'greater_than':
                return $contextValue > $value;
            case 'less_than':
                return $contextValue < $value;
            case 'between':
                return $contextValue >= $value[0] && $contextValue <= $value[1];
            case 'in_array':
                return in_array($contextValue, $value);
            case 'not_in_array':
                return !in_array($contextValue, $value);
            default:
                return false;
        }
    }

    protected function getFallbackContent(CreativeVariant $variant): array
    {
        return [
            'type' => 'fallback',
            'content' => $variant->content['fallback'] ?? $variant->content,
        ];
    }

    protected function replaceDynamicVariables(array $content, array $variables, array $context): array
    {
        $replaced = [];

        foreach ($content as $key => $value) {
            if (is_array($value)) {
                $replaced[$key] = $this->replaceDynamicVariables($value, $variables, $context);
            } else {
                $replaced[$key] = $this->replaceVariable($value, $variables, $context);
            }
        }

        return $replaced;
    }

    protected function replaceVariable(string $value, array $variables, array $context): string
    {
        preg_match_all('/\{\{(.*?)\}\}/', $value, $matches);

        if (empty($matches[1])) {
            return $value;
        }

        foreach ($matches[1] as $match) {
            $variableName = trim($match);
            if (isset($variables[$variableName])) {
                $replacement = $this->getVariableValue($variables[$variableName], $context);
                $value = str_replace("{{$variableName}}", $replacement, $value);
            }
        }

        return $value;
    }

    protected function getVariableValue(array $variable, array $context): string
    {
        $type = $variable['type'] ?? 'static';
        $value = $variable['value'] ?? '';

        switch ($type) {
            case 'context':
                return $context[$value] ?? '';
            case 'function':
                return $this->executeDynamicFunction($value, $context);
            case 'api':
                return $this->fetchApiValue($value, $context);
            default:
                return $value;
        }
    }

    protected function executeDynamicFunction(string $function, array $context): string
    {
        switch ($function) {
            case 'current_time':
                return now()->format('Y-m-d H:i:s');
            case 'user_location':
                return $context['location'] ?? 'Unknown';
            case 'device_type':
                return $context['device_type'] ?? 'Unknown';
            case 'weather':
                return $this->getWeatherInfo($context['location'] ?? '');
            default:
                return '';
        }
    }

    protected function fetchApiValue(array $config, array $context): string
    {
        $cacheKey = "dynamic_content:api:{$config['endpoint']}:" . md5(json_encode($context));
        
        return Cache::remember($cacheKey, now()->addMinutes(15), function () use ($config, $context) {
            try {
                // Implement API call logic here
                return 'API Value';
            } catch (\Exception $e) {
                return $config['fallback'] ?? '';
            }
        });
    }

    protected function validateContentStructure(array $content): bool
    {
        // Implement content structure validation
        return true;
    }

    protected function validateVariables(array $variables): bool
    {
        foreach ($variables as $variable) {
            if (!isset($variable['type']) || !isset($variable['value'])) {
                return false;
            }

            if (!in_array($variable['type'], ['static', 'context', 'function', 'api'])) {
                return false;
            }
        }

        return true;
    }

    protected function validateVariableUsage(array $content, array $variables): bool
    {
        $contentString = json_encode($content);
        preg_match_all('/\{\{(.*?)\}\}/', $contentString, $matches);

        foreach ($matches[1] as $match) {
            $variableName = trim($match);
            if (!isset($variables[$variableName])) {
                return false;
            }
        }

        return true;
    }

    protected function getWeatherInfo(string $location): string
    {
        // Implement weather API integration
        return 'Sunny';
    }
}
