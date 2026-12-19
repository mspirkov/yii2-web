<?php

declare(strict_types=1);

use ShipMonk\ComposerDependencyAnalyser\Config\Configuration;
use ShipMonk\ComposerDependencyAnalyser\Config\ErrorType;

return (new Configuration())
    // Optional dependencies (see `suggest` in composer.json), each one is used only in its own namespace.
    ->ignoreErrorsOnPackageAndPath('yiisoft/yii2-bootstrap', __DIR__ . '/src/Bootstrap3', [ErrorType::DEV_DEPENDENCY_IN_PROD])
    ->ignoreErrorsOnPackageAndPath('yiisoft/yii2-bootstrap4', __DIR__ . '/src/Bootstrap4', [ErrorType::DEV_DEPENDENCY_IN_PROD])
    ->ignoreErrorsOnPackageAndPath('yiisoft/yii2-bootstrap5', __DIR__ . '/src/Bootstrap5', [ErrorType::DEV_DEPENDENCY_IN_PROD]);
