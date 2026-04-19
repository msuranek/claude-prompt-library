<?php

declare(strict_types=1);

namespace Msuranek\ClaudePromptLibrary\Prompts;

interface PromptInterface
{
	/**
	 * Returns the system prompt string.
	 * Pass this as the 'system' parameter in Claude API calls.
	 */
	public function getSystemPrompt(): string;

	/**
	 * Short description of what this prompt does.
	 */
	public function getDescription(): string;

	/**
	 * Recommended Claude model for this prompt.
	 */
	public function getRecommendedModel(): string;
}
