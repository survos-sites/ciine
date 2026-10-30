<?php

declare(strict_types=1);

namespace App\Workflow;

use App\Entity\Cast;
use Survos\WorkflowExtrasBundle\Attribute\AsWorkflow;
use Survos\WorkflowExtrasBundle\Attribute\Place;
use Survos\WorkflowExtrasBundle\Attribute\Transition;

/**
 * ciine.survos.com cast-processing pipeline.
 *
 *   uploaded → cleaned → enriched → skill
 *
 * The workflow lives in the app (not the reusable ciine-bundle) because the
 * enrich/build-skill steps are opinionated AI concerns of this hub. Its subject
 * is the bundle's Cast entity, driven via Cast::$marking.
 */
#[AsWorkflow(name: self::WORKFLOW_NAME, supports: [Cast::class], description: 'ciine.survos.com cast-processing pipeline')]
class CastWFDefinition
{
    public const WORKFLOW_NAME = 'CastWorkflow';

    #[Place(initial: true)]
    public const PLACE_UPLOADED = 'uploaded';

    #[Place]
    public const PLACE_CLEANED = 'cleaned';

    #[Place]
    public const PLACE_ENRICHED = 'enriched';

    #[Place]
    public const PLACE_SKILL = 'skill';

    #[Transition(from: [self::PLACE_UPLOADED], to: self::PLACE_CLEANED)]
    public const TRANSITION_CLEAN = 'clean';

    #[Transition(from: [self::PLACE_CLEANED], to: self::PLACE_ENRICHED)]
    public const TRANSITION_ENRICH = 'enrich';

    #[Transition(from: [self::PLACE_ENRICHED], to: self::PLACE_SKILL)]
    public const TRANSITION_BUILD_SKILL = 'build_skill';
}
