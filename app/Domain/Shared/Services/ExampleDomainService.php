<?php

declare(strict_types=1);

namespace App\Domain\Shared\Services;

/**
 * ExampleDomainService — TEMPLATE ONLY, delete once you add a real one.
 *
 * A Domain Service belongs in app/Domain/{Module}/Services/ ONLY when the
 * logic:
 *   1. Is a genuine domain rule (not persistence, not orchestration).
 *   2. Does not naturally belong to a single Entity or Value Object.
 *   3. Involves more than one domain concept — often more than one
 *      Entity/Repository, as sketched in transferBalance() below.
 *
 * Do NOT put create()/update()/delete()/getList()/paginate() in a Domain
 * Service — that is CRUD forwarding, not domain behavior. It belongs in an
 * Application Command/Query that talks to the Repository directly instead
 * (see App\Application\{Module}\{Entity}\Commands and \Queries).
 *
 * Real examples once your business rules exist: PricingService,
 * TaxCalculationService, CreditLimitService, TransferService.
 */
final class ExampleDomainService
{
    /**
     * A genuine domain rule: a single, self-contained decision with an
     * invariant to enforce. This is what belongs on an Entity/VO when it
     * only concerns ONE aggregate — shown here just to contrast with the
     * multi-aggregate case below.
     *
     * @throws \DomainException when the requested amount is not allowed
     */
    public function ensureWithinLimit(float $requestedAmount, float $limit): void
    {
        if ($requestedAmount > $limit) {
            throw new \DomainException(
                sprintf('Requested amount %.2f exceeds the allowed limit %.2f.', $requestedAmount, $limit)
            );
        }
    }

    /**
     * A domain rule that spans TWO aggregates at once — the exact situation
     * a Domain Service exists for, because it doesn't naturally belong to
     * either side alone. Inject the Repository *interfaces* of whichever
     * Entities the real rule needs (never Eloquent models directly):
     *
     *     public function __construct(
     *         private readonly SourceAccountRepositoryInterface $sourceRepo,
     *         private readonly TargetAccountRepositoryInterface $targetRepo,
     *     ) {}
     *
     * Sketch of the real method (left commented out — fill in with your
     * actual invariant once you have one; do not uncomment as-is):
     *
     *     public function transferBalance(int $sourceId, int $targetId, float $amount): void
     *     {
     *         $source = $this->sourceRepo->findOrFail($sourceId);
     *         $target = $this->targetRepo->findOrFail($targetId);
     *
     *         $this->ensureWithinLimit($amount, $source->availableBalance());
     *
     *         // Coordinate the two aggregates here. Keep the actual
     *         // balance/limit checks on the Entities themselves — this
     *         // class only orchestrates between them and enforces the
     *         // rule that spans both.
     *     }
     */
}
