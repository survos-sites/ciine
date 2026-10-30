<?php

declare(strict_types=1);

namespace App\Workflow;

use App\Entity\Ciine;
use Survos\WorkflowExtrasBundle\Attribute\AsWorkflow;
use Survos\WorkflowExtrasBundle\Attribute\Place;
use Survos\WorkflowExtrasBundle\Attribute\Transition;
use Survos\WorkflowMessengerBundle\Attribute\Transition as AsyncTransition;

#[AsWorkflow(name: self::WORKFLOW_NAME, supports: [Ciine::class], description: 'A scraped asciinema.org listing row: download its cast, then scrape the detail page')]
class CiineWFDefinition
{
    public const WORKFLOW_NAME = 'CiineWorkflow';

    #[Place(
        initial: true,
        description: 'Listing row loaded from the explore JSONL; the cast has not been downloaded',
        next: [self::TRANSITION_DOWNLOAD],
    )]
    public const PLACE_BASIC = 'basic';

    #[Place(description: 'The .cast file is on disk and a Cast row exists')]
    public const PLACE_DOWNLOADED = 'downloaded';

    #[Place(description: 'Detail page scraped')]
    public const PLACE_DETAILED = 'detailed';

    #[AsyncTransition(
        from: [self::PLACE_BASIC],
        to: self::PLACE_DOWNLOADED,
        description: 'Download the .cast file and store it as a Cast',
        async: true,
        transport: 'async',
    )]
    public const TRANSITION_DOWNLOAD = 'download';

    #[Transition(
        from: [self::PLACE_DOWNLOADED],
        to: self::PLACE_DETAILED,
        description: 'Scrape the detail page',
    )]
    public const TRANSITION_SCRAPE = 'scrape';
}
