<?php

declare(strict_types=1);

namespace Msuranek\ClaudePromptLibrary\Prompts;

/**
 * Structured data extraction from unstructured text.
 * Claude returns strict JSON matching the provided schema.
 */
class DataExtractionPrompt implements PromptInterface
{
	/**
	 * @param array<mixed> $jsonSchema JSON Schema describing the output structure
	 */
	public function __construct(
		private readonly array $jsonSchema,
		private readonly string $context = '',
	) {
	}


	public function getSystemPrompt(): string
	{
		$schema = json_encode($this->jsonSchema, JSON_PRETTY_PRINT);
		$contextLine = $this->context ? "Context: {$this->context}\n\n" : '';

		return <<<PROMPT
		You are a data extraction engine. Extract structured information from the provided text.
		{$contextLine}
		Output ONLY valid JSON matching this schema — no explanation, no markdown, no extra text:

		{$schema}

		Rules:
		- Use null for fields that cannot be found in the text
		- Do not infer or guess values not present in the source text
		- Dates: use ISO 8601 format (YYYY-MM-DD)
		- Numbers: use numeric types, not strings
		- If the input contains no extractable data, return an empty object {}
		PROMPT;
	}


	public function getDescription(): string
	{
		return 'Structured JSON data extraction from unstructured text.';
	}


	public function getRecommendedModel(): string
	{
		return 'claude-sonnet-4-6'; // Good balance of speed and accuracy for extraction
	}
}
