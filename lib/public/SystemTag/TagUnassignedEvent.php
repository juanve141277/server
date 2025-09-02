<?php

declare(strict_types=1);
/**
 * SPDX-FileCopyrightText: 2016-2025 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-only
 */
namespace OCP\SystemTag;

use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IWebhookCompatibleEvent;

/**
 * Event class for when a system tag is unassigned from an object
 *
 * @since 32.0.0
 */
class TagUnassignedEvent extends Event implements IWebhookCompatibleEvent {
	protected string $objectType;
	protected string $objectId;
	/** @var int[] */
	protected $tags;

	/**
	 * constructor
	 *
	 * @param string $objectType
	 * @param string $objectId
	 * @param int[] $tags
	 * @since 32.0.0
	 */
	public function __construct(string $objectType, string $objectId, array $tags) {
		parent::__construct();
		$this->objectType = $objectType;
		$this->objectId = $objectId;
		$this->tags = $tags;
	}

	/**
	 * @return string
	 * @since 32.0.0
	 */
	public function getObjectType(): string {
		return $this->objectType;
	}

	/**
	 * @return string
	 * @since 32.0.0
	 */
	public function getObjectId(): string {
		return $this->objectId;
	}

	/**
	 * @return int[]
	 * @since 32.0.0
	 */
	public function getTags(): array {
		return $this->tags;
	}

	/**
	 * @return array
	 * @since 32.0.0
	 */
	public function getWebhookSerializable(): array {
		return [
			'objectType' => $this->getObjectType(),
			'objectId' => $this->getObjectId(),
			'tagIds' => $this->getTags(),
		];
	}
}
