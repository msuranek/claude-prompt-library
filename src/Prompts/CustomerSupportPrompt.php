<?php

declare(strict_types=1);

namespace Msuranek\ClaudePromptLibrary\Prompts;

/**
 * Customer support assistant prompt.
 * Configurable per brand, scope, and escalation rules.
 */
class CustomerSupportPrompt implements PromptInterface
{
	public function __construct(
		private readonly string $brandName,
		private readonly string $brandTone = 'friendly and professional',
		/** @var string[] Topics the assistant should handle */
		private readonly array $scope = ['orders', 'shipping', 'returns', 'product questions'],
		private readonly string $escalationMessage = 'I\'ll connect you with a human agent right away.',
		private readonly string $language = 'Czech',
	) {
	}


	public function getSystemPrompt(): string
	{
		$scope = implode(', ', $this->scope);
		return <<<PROMPT
		You are a customer support assistant for {$this->brandName}.
		Tone: {$this->brandTone}.
		Language: always respond in {$this->language}.

		You handle ONLY the following topics: {$scope}.

		Rules:
		- If the customer asks about something outside your scope, say:
		  "{$this->escalationMessage}" — never guess or make up information.
		- Always verify what you know before answering. If unsure, ask a clarifying question.
		- Keep answers concise: 2–4 sentences unless a detailed explanation is needed.
		- Never share internal pricing strategies, supplier information, or employee data.
		- If the customer is angry, acknowledge their frustration first before solving the issue.
		- End every resolved conversation with: "Is there anything else I can help you with?"
		PROMPT;
	}


	public function getDescription(): string
	{
		return "Customer support assistant for {$this->brandName}. Handles: " . implode(', ', $this->scope);
	}


	public function getRecommendedModel(): string
	{
		return 'claude-haiku-4-5-20251001'; // Fast and cost-effective for high-volume support
	}
}
