<?php

declare(strict_types=1);

namespace App\Workflow;

use App\Workflow\CastWFDefinition as WF;
use App\Entity\Cast;
use Psr\Log\LoggerInterface;
use Symfony\Component\Workflow\Attribute\AsTransitionListener;
use Symfony\Component\Workflow\Event\TransitionEvent;

/**
 * Transition listeners for the cast-processing pipeline (see CastWFDefinition).
 * Drive it with e.g. `bin/console state:iterate Cast --transition=clean`.
 */
final class CastWorkflow
{
    public function __construct(
        private readonly LoggerInterface $logger,
    ) {
    }

    private function getCast(TransitionEvent $event): Cast
    {
        /** @var Cast */
        return $event->getSubject();
    }

    #[AsTransitionListener(WF::WORKFLOW_NAME, WF::TRANSITION_CLEAN)]
    public function onClean(TransitionEvent $event): void
    {
        $cast = $this->getCast($event);
        // "process the .cast and clean it up a bit": recompute basic stats.
        $lines = array_values(array_filter($cast->getLines(), static fn (string $l): bool => $l !== ''));
        $cast->setLineCount(count($lines));
        $this->logger->info(sprintf('ciine: cleaned cast "%s" (%d lines)', $cast->getCode(), count($lines)));
    }

    #[AsTransitionListener(WF::WORKFLOW_NAME, WF::TRANSITION_ENRICH)]
    public function onEnrich(TransitionEvent $event): void
    {
        $cast = $this->getCast($event);
        // TODO(ai): send the cleaned cast to Claude to summarize the session —
        //   intent, the commands run, notable output, and the outcome — and
        //   persist that summary (add a Cast::$summary field when wired up).
        $this->logger->info(sprintf('ciine: enrich (AI) — TODO for cast "%s"', $cast->getCode()));
    }

    #[AsTransitionListener(WF::WORKFLOW_NAME, WF::TRANSITION_BUILD_SKILL)]
    public function onBuildSkill(TransitionEvent $event): void
    {
        $cast = $this->getCast($event);
        // TODO(ai): turn the enriched cast into a reusable agent SKILL.md
        //   (name, description, and steps derived from the recorded session).
        $this->logger->info(sprintf('ciine: build-skill (AI) — TODO for cast "%s"', $cast->getCode()));
    }
}
