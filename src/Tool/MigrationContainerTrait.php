<?php

declare(strict_types=1);

/*
 * This source file is available under two different licenses:
 *   - GNU General Public License version 3 (GPLv3)
 *   - DACHCOM Commercial License (DCL)
 * Full copyright and license information is available in
 * LICENSE.md which is distributed with this source code.
 *
 * @copyright  Copyright (c) DACHCOM.DIGITAL AG (https://www.dachcom-digital.com)
 * @license    GPLv3 and DCL
 */

namespace FormBuilderBundle\Tool;

use Pimcore;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * For migrations that need services: Doctrine Migrations creates migrations without the container, and no version of
 * DoctrineMigrationsBundle injects it through Pimcore's ContainerAwareInterface.
 */
trait MigrationContainerTrait
{
    private function getContainer(): ContainerInterface
    {
        $container = Pimcore::getContainer();
        if ($container === null) {
            throw new \RuntimeException('This migration needs the service container of a booted Pimcore kernel.');
        }

        return $container;
    }
}
