<?php

namespace App\Rules;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SafeText implements ValidationRule {

    public function validate(string $attribute, mixed $value, Closure $fail): void{
        $patterns = [
            // SQL keywords
            '/\b(SELECT|INSERT|UPDATE|DELETE|DROP|UNION|ALTER|CREATE|TRUNCATE)\b/i',

            // Shell/system commands
            '/\b(rm|sudo|wget|curl|chmod|chown|bash|sh|powershell|cmd)\b/i',

            // PHP execution functions
            '/\b(exec|system|shell_exec|passthru|eval)\b/i',

            // Script tags
            '/<script\b[^>]*>(.*?)<\/script>/is',

            // SQL boolean tautologies / injection fragments
            '/\b(OR|AND)\b\s*[\'"`]?\w+[\'"`]?\s*=\s*[\'"`]?\w+[\'"`]?/i',
            '/[\'"`]\s*\b(OR|AND)\b\s*[\'"`]?\w+[\'"`]?\s*=\s*[\'"`]?\w+[\'"`]?/i',

            // SQL comment/injection symbols
            '/(--|\#|\/\*|\*\/|;)/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $value)) {
                $fail('The '.$attribute.' contains potentially unsafe content. Please rectify it.');
                return;
            }
        }
    }
}
