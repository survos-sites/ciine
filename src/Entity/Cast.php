<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\CastRepository;
use App\Workflow\CastWFDefinition;
use Doctrine\ORM\Mapping as ORM;
use Survos\CiineBundle\Entity\CastBase;
use Survos\StateBundle\Traits\MarkingInterface;
use Survos\StateBundle\Traits\MarkingTrait;

/**
 * The ciine.survos.com cast: the bundle's CastBase plus this hub's concerns.
 * Today: the processing-pipeline marking (see CastWFDefinition).
 * Later: uploader (user id), votes, bookmarks.
 */
#[ORM\Entity(repositoryClass: CastRepository::class)]
#[ORM\Table(name: 'cast')]
class Cast extends CastBase implements MarkingInterface
{
    use MarkingTrait;

    public function __construct(?string $code = null)
    {
        parent::__construct($code);
        $this->marking = CastWFDefinition::PLACE_UPLOADED;
    }
}
