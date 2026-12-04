<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return new Config()
    ->setRiskyAllowed(false)
    ->setRules([
        '@PER-CS' => true,
        '@PHP8x5Migration' => true,
        'no_unused_imports' => true,
        'ordered_imports' => [
            'sort_algorithm' => 'alpha',
            'imports_order' => ['class', 'function', 'const'],
        ],
    ])
    ->setFinder(
        new Finder()
            ->in(__DIR__)
            ->exclude([
                'bootstrap/cache',
                'node_modules',
                'storage',
            ])
            ->notName([
                '*.blade.php',
                '_ide_helper.php',
                '_ide_helper_models.php',
                '.phpstorm.meta.php',
            ])
    )
;
