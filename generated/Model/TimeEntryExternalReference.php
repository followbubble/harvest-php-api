<?php

/*
 * This file is part of JoliCode's Harvest PHP API project.
 *
 * (c) JoliCode <coucou@jolicode.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JoliCode\Harvest\Api\Model;

use JoliCode\Harvest\Api\Runtime\AdditionalAndPatternProperties;
use JoliCode\Harvest\Api\Runtime\AdditionalPropertiesInterface;

class TimeEntryExternalReference implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * @var string|null
     */
    protected $id;
    /**
     * @var string|null
     */
    protected $groupId;
    /**
     * @var string|null
     */
    protected $accountId;
    /**
     * @var string|null
     */
    protected $permalink;
    /**
     * @var string|null
     */
    protected $service;
    /**
     * @var string|null
     */
    protected $serviceIconUrl;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;

        return $this;
    }

    public function getGroupId(): ?string
    {
        return $this->groupId;
    }

    public function setGroupId(?string $groupId): self
    {
        $this->initialized['groupId'] = true;
        $this->groupId = $groupId;

        return $this;
    }

    public function getAccountId(): ?string
    {
        return $this->accountId;
    }

    public function setAccountId(?string $accountId): self
    {
        $this->initialized['accountId'] = true;
        $this->accountId = $accountId;

        return $this;
    }

    public function getPermalink(): ?string
    {
        return $this->permalink;
    }

    public function setPermalink(?string $permalink): self
    {
        $this->initialized['permalink'] = true;
        $this->permalink = $permalink;

        return $this;
    }

    public function getService(): ?string
    {
        return $this->service;
    }

    public function setService(?string $service): self
    {
        $this->initialized['service'] = true;
        $this->service = $service;

        return $this;
    }

    public function getServiceIconUrl(): ?string
    {
        return $this->serviceIconUrl;
    }

    public function setServiceIconUrl(?string $serviceIconUrl): self
    {
        $this->initialized['serviceIconUrl'] = true;
        $this->serviceIconUrl = $serviceIconUrl;

        return $this;
    }

    public function definedProperties(): array
    {
        return ['id' => ['id', 'getId', 'setId'], 'groupId' => ['group_id', 'getGroupId', 'setGroupId'], 'accountId' => ['account_id', 'getAccountId', 'setAccountId'], 'permalink' => ['permalink', 'getPermalink', 'setPermalink'], 'service' => ['service', 'getService', 'setService'], 'serviceIconUrl' => ['service_icon_url', 'getServiceIconUrl', 'setServiceIconUrl']];
    }
}
