<?php

/**
 * The file is part of the "webifycms/ext-user", WebifyCMS extension package.
 *
 * @see https://webifycms.com/extension/user
 *
 * @copyright Copyright (c) 2023 - Present WebifyCMS
 * @license https://webifycms.com/license
 * @author Mohammed Shifreen <mshifreen@gmail.com>
 */
declare(strict_types=1);

namespace Webify\User\Context\Authorization\Domain\Service;

use Webify\Base\Domain\Contract\Authorization\{AuthorizableResourceInterface, AuthorizableSubjectInterface};
use Webify\Base\Domain\Contract\Authorization\Service\RuleRegistryInterface;
use Webify\User\Context\Authorization\Domain\Exception\RoleNotFoundException;
use Webify\User\Context\Authorization\Domain\Repository\{RoleAssignmentRepositoryInterface, RoleRepositoryInterface};
use Webify\User\Context\Authorization\Domain\ValueObject\{SubjectId, TenantId};

/**
 * Decides whether a subject may do something to a resource.
 *
 * A subject is whoever is asking, usually a signed-in person, and a resource is whatever they
 * are trying to reach. The answer comes from the roles the subject has been given.
 */
final class Authorization
{
	/**
	 * Answers already worked out, so the same question is not asked twice.
	 *
	 * The key names the action, the subject, the resource and the organisation; the value is
	 * the answer, yes or no.
	 *
	 * @var array<string, bool>
	 */
	private array $cache = [];

	public function __construct(
		private readonly RoleRepositoryInterface $roleRepository,
		private readonly RoleAssignmentRepositoryInterface $assignmentRepository,
		private readonly RuleRegistryInterface $ruleRegistry
	) {}

	/**
	 * Reports whether the subject may perform the action on the resource.
	 *
	 * The answer is remembered, so asking the same question again about the same resource is
	 * answered straight away.
	 *
	 * @param string                        $action   the action being checked for authorization
	 * @param AuthorizableSubjectInterface  $subject  the subject whose authorization is being evaluated
	 * @param AuthorizableResourceInterface $resource the resource for which access is being checked
	 *
	 * @return bool returns true if the subject is authorized to access the resource, false otherwise
	 */
	public function authorize(
		string $action,
		AuthorizableSubjectInterface $subject,
		AuthorizableResourceInterface $resource
	): bool {
		$key = $this->generateCacheKey($action, $subject, $resource);

		if (isset($this->cache[$key])) {
			return $this->cache[$key];
		}

		return $this->cache[$key] = $this->evaluate($action, $subject, $resource);
	}

	/**
	 * Works out the answer from the roles the subject has been given.
	 *
	 * 1. Collects the assignments the subject has and the rules that apply to the resource.
	 * 2. Skips any assignment that has expired or does not apply in the organisation the
	 *    subject is working in.
	 * 3. Looks up the role of each remaining assignment and checks whether it allows the
	 *    action on the resource.
	 * 4. Checks that every rule applying to the resource is satisfied.
	 * 5. Answers yes as soon as one assignment gives access, and no if none of them do.
	 *
	 * A role that no longer exists is treated as giving no access, so an assignment left
	 * behind by a deleted role cannot open the site up.
	 */
	private function evaluate(
		string $action,
		AuthorizableSubjectInterface $subject,
		AuthorizableResourceInterface $resource
	): bool {
		try {
			$assignments = $this->assignmentRepository->getBySubjectId(SubjectId::fromString($subject->subjectId()));
			$rules       = $this->ruleRegistry->getAllApplicableTo($resource);

			foreach ($assignments as $assignment) {
				if (
					$assignment->isExpired()
					|| !$assignment->isApplicableFor($this->getTenantId($subject->tenantId()))
				) {
					continue;
				}

				$role = $this->roleRepository->getById($assignment->getRoleId());

				if (!$role->allows($resource->resourceScope(), $action, $resource->resourceType())) {
					continue;
				}

				foreach ($rules as $rule) {
					if (!$rule->isSatisfied($subject, $resource)) {
						continue 2;
					}
				}

				return true;
			}

			return false;
		} catch (RoleNotFoundException) {
			return false;
		}
	}

	/**
	 * Turns the organisation the subject belongs to into a value object, or gives nothing
	 * back when the subject belongs to none.
	 */
	private function getTenantId(?string $tenantId): ?TenantId
	{
		return null !== $tenantId ? TenantId::fromString($tenantId) : null;
	}

	/**
	 * Builds the name the answer is remembered under.
	 *
	 * It names the action, the subject, the resource and the organisation, so two different
	 * questions can never share one answer.
	 *
	 * @param string                        $action   the action being performed
	 * @param AuthorizableSubjectInterface  $subject  the subject associated with the action
	 * @param AuthorizableResourceInterface $resource the resource associated with the action
	 *
	 * @return string the generated cache key
	 */
	private function generateCacheKey(
		string $action,
		AuthorizableSubjectInterface $subject,
		AuthorizableResourceInterface $resource
	): string {
		return implode(
			'|',
			[
				$action,
				$subject->subjectId(),
				$resource->resourceScope(),
				$resource->resourceType(),
				$resource->resourceId(),
				$subject->tenantId() ?? 'global',
			]
		);
	}
}
