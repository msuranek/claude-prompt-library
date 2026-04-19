# claude-prompt-library

Curated collection of production-ready system prompts for the Claude API. Each prompt is a PHP class — configurable, type-safe, and documented.

## Install

```bash
composer require msuranek/claude-prompt-library
```

## Prompts

| Class | Use case | Recommended model |
|---|---|---|
| `CustomerSupportPrompt` | E-commerce / SaaS support chatbot | Haiku (cost-efficient) |
| `CodeReviewPrompt` | Automated PR code review | Opus (best reasoning) |
| `DataExtractionPrompt` | Extract structured JSON from any text | Sonnet |
| `SummarizationPrompt` | Bullet points, TL;DR, executive summary | Haiku |

## Usage

```php
use Msuranek\ClaudePromptLibrary\Prompts\CustomerSupportPrompt;

$prompt = new CustomerSupportPrompt(
    brandName: 'Moda.cz',
    brandTone: 'friendly and helpful',
    scope: ['orders', 'returns', 'sizing'],
    language: 'Czech',
);

// Use with Claude API
$response = $client->messages()->create([
    'model'   => $prompt->getRecommendedModel(),
    'system'  => $prompt->getSystemPrompt(),
    'messages' => [['role' => 'user', 'content' => $userMessage]],
    'max_tokens' => 512,
]);
```

### Data extraction example

```php
use Msuranek\ClaudePromptLibrary\Prompts\DataExtractionPrompt;

$prompt = new DataExtractionPrompt(
    jsonSchema: [
        'type' => 'object',
        'properties' => [
            'invoice_number' => ['type' => 'string'],
            'date'           => ['type' => 'string', 'format' => 'date'],
            'total_amount'   => ['type' => 'number'],
            'vendor'         => ['type' => 'string'],
        ],
    ],
    context: 'Extracting data from Czech invoice documents',
);
```

### Code review example

```php
use Msuranek\ClaudePromptLibrary\Prompts\CodeReviewPrompt;

$prompt = new CodeReviewPrompt(
    language: 'PHP',
    framework: 'Nette',
    focus: ['security', 'performance'],
    outputLanguage: 'Czech',
);
```

## Markdown prompt files

The `prompts/` directory contains the same prompts as standalone Markdown files — useful for copying into Claude.ai, system prompt editors, or documentation.

## License

MIT — [Martin Šuránek](https://github.com/msuranek)
