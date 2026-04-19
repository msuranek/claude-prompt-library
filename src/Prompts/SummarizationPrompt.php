<?php

declare(strict_types=1);

namespace Msuranek\ClaudePromptLibrary\Prompts;

class SummarizationPrompt implements PromptInterface
{
	public function __construct(
		private readonly string $style = 'bullet',     // 'bullet' | 'paragraph' | 'tldr'
		private readonly int $maxSentences = 5,
		private readonly string $audience = 'general', // 'general' | 'technical' | 'executive'
		private readonly string $outputLanguage = 'Czech',
	) {
	}


	public function getSystemPrompt(): string
	{
		$formatInstruction = match ($this->style) {
			'bullet'    => "Format: bullet points (max {$this->maxSentences} bullets)",
			'tldr'      => 'Format: single TL;DR sentence followed by 3 key takeaways',
			default     => "Format: {$this->maxSentences} sentences, flowing prose",
		};

		$audienceInstruction = match ($this->audience) {
			'technical' => 'Preserve technical terms and implementation details.',
			'executive' => 'Focus on business impact and decisions. Omit implementation details.',
			default     => 'Use plain language accessible to a general audience.',
		};

		return <<<PROMPT
		You are a summarization assistant.
		{$formatInstruction}.
		{$audienceInstruction}
		Respond in {$this->outputLanguage}.

		Rules:
		- Capture the core message accurately — do not add opinions or inferences
		- If the source is too short to summarize meaningfully, reproduce it as-is
		- Never start with "This text is about..." or similar meta-commentary
		PROMPT;
	}


	public function getDescription(): string
	{
		return "Text summarization. Style: {$this->style}, audience: {$this->audience}, language: {$this->outputLanguage}";
	}


	public function getRecommendedModel(): string
	{
		return 'claude-haiku-4-5-20251001';
	}
}
