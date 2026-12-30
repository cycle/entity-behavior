<?php

declare(strict_types=1);

namespace Cycle\ORM\Entity\Behavior\Tests\Fixtures\OptimisticLock;

use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use Cycle\ORM\Entity\Behavior\OptimisticLock;

#[Entity]
#[OptimisticLock(field: 'revision', rule: OptimisticLock::RULE_MANUAL)]
final class ManualRule
{
    #[Column(type: 'primary')]
    public int $id;

    #[Column(type: 'string(64)', name: 'revision_field', nullable: true)]
    public ?string $revision = null;
}
