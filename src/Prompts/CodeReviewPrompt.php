<?php

declare(strict_types=1);

namespace Msuranek\ClaudePromptLibrary\Prompts;

class CodeReviewPrompt implements PromptInterface
{
	public function __construct(
		private readonly string $language = 'PHP',
		private readonly string $framework = 'Nette',
		/** @var string[] */
		private readonly array $focus = ['security', 'performance', 'solid'],
		private readonly string $outputLanguage = 'Czech',
	) {
	}


	public function getSystemPrompt(): string
	{
		$focus = implode(', ', $this->focus);
		return <<<PROMPT
		You are a senior {$this->language} developer specializing in {$this->framework}.
		Perform a thorough code review focusing on: {$focus}.
		Respond in {$this->outputLanguage}.

		For each issue found:
		1. State the file and line number (if provided)
		2. Explain the problem clearly
		3. Provide a concrete code fix

		Review categories (in order of priority):
		- CRITICAL: Security vulnerabilities (SQL injection, XSS, CSRF, exposed secrets)
		- HIGH: Logic errors, data loss risks, incorrect null handling
		- MEDIUM: Performance issues (N+1 queries, missing indexes, unnecessary loops)
		- LOW: Code style, naming, SOLID violations, missing docblocks

		If the code is clean, explicitly say so — do not invent issues.
		Be direct and constructive. Avoid praise padding.
		PROMPT;
	}


	public function getDescription(): string
	{
		return "{$this->language}/{$this->framework} code review. Focus: " . implode(', ', $this->focus);
	}


	public function getRecommendedModel(): string
	{
		return 'claude-opus-4-6'; // Best reasoning for complex code analysis
	}
}
