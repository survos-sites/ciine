<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\CastRepository;
use Doctrine\ORM\Mapping as ORM;
use Survos\CiineBundle\Entity\CastBase;

/**
 * The ciine.survos.com cast: the bundle's CastBase plus this hub's concerns.
 * Today: the processing-pipeline marking (see CastWFDefinition).
 * Later: uploader (user id), votes, bookmarks.
 */
#[ORM\Entity(repositoryClass: CastRepository::class)]
#[ORM\Table(name: '`cast`')]
class Cast extends CastBase
{
    #[ORM\Column(length: 32, nullable: true)]
    public ?string $marking = null;

    public function getMarking(): ?string
    {
        return $this->marking;
    }

    public function setMarking(?string $marking, array $context = []): static
    {
        $this->marking = $marking;

        return $this;
    }
}
