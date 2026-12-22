<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateDuoQuestionCatalog extends Command
{
    protected $signature = 'duo:generate-catalog';

    protected $description = 'Normalise et valide le catalogue de questions';

    public function handle(): int
    {
        $path = resource_path('data/duo_question_catalog.json');

        if (! is_file($path)) {
            $this->error('Catalogue introuvable : '.$path);

            return self::FAILURE;
        }

        $catalog = json_decode(file_get_contents($path), true);
        if (! is_array($catalog)
            || ! isset($catalog['items'], $catalog['prompts'])
            || ! is_array($catalog['items'])
            || ! is_array($catalog['prompts'])) {
            $this->error('Le catalogue JSON est invalide.');

            return self::FAILURE;
        }

        $prompts = [];
        foreach (['soft', 'hard'] as $mode) {
            foreach (['truth', 'action'] as $type) {
                if (! isset($catalog['prompts'][$mode][$type]) || ! is_array($catalog['prompts'][$mode][$type])) {
                    $this->error("La liste {$mode}/{$type} est manquante.");

                    return self::FAILURE;
                }

                $prompts[$mode][$type] = array_values(array_unique(array_filter(
                    array_map('trim', $catalog['prompts'][$mode][$type]),
                    fn (string $text): bool => $text !== ''
                )));
            }
        }

        $uniqueItems = [];
        foreach ($catalog['items'] as $item) {
            if (! is_array($item) || ! isset($item['theme'], $item['label'], $item['tagClass'], $item['text'])) {
                $this->error('Une question du catalogue est incomplète.');

                return self::FAILURE;
            }

            $text = trim($item['text']);
            if ($text === '') {
                continue;
            }

            $uniqueItems[$text] = [
                'theme' => trim($item['theme']),
                'label' => trim($item['label']),
                'tagClass' => trim($item['tagClass']),
                'text' => $text,
            ];
        }

        $items = [];
        foreach ($uniqueItems as $item) {
            $items[] = ['id' => count($items) + 1] + $item;
        }

        file_put_contents($path, json_encode([
            'version' => 5,
            'count' => count($items),
            'items' => $items,
            'prompts' => $prompts,
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT).PHP_EOL);

        $this->info('Catalogue normalisé : '.count($items).' questions.');

        return self::SUCCESS;
    }
}
