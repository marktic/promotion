<?php

declare(strict_types=1);

namespace Marktic\Promotion\GiftCards\DataObjects;

use ByTIC\DataObjects\Behaviors\Serializable\SerializableTrait;
use JsonSerializable;
use Nip\Utility\EncodedHtmlString;
use Serializable;

/**
 * @phpstan-consistent-constructor
 */
class GiftCardParty implements JsonSerializable, Serializable
{
    public const TYPE_SENDER = 'sender';
    public const TYPE_RECIPIENT = 'recipient';

    public const TYPES = [
        self::TYPE_SENDER,
        self::TYPE_RECIPIENT,
    ];

    use SerializableTrait;

    protected ?string $first_name = null;
    protected ?string $last_name = null;
    protected ?string $email = null;
    protected ?string $phone = null;

    public static function from(GiftCardParty|array|null $recipient)
    {
        if ($recipient instanceof GiftCardParty) {
            return $recipient;
        }
        if (is_array($recipient)) {
            return self::fromArray($recipient);
        }
        return null;
    }

    private static function fromArray(GiftCardParty|array $recipient)
    {
        $party = new static();
        $party->populateFromArray($recipient);
        return $party;
    }

    public function populateFromArray(array $data)
    {
        $this->setFirstName($data['first_name'] ?? null);
        $this->setLastName($data['last_name'] ?? null);
        $this->setEmail($data['email'] ?? null);
        $this->setPhone($data['phone'] ?? null);
        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->first_name;
    }

    public function setFirstName(?string $first_name): void
    {
        $this->first_name = $first_name;
    }

    public function getLastName(): ?string
    {
        return $this->last_name;
    }

    public function setLastName(?string $last_name): void
    {
        $this->last_name = $last_name;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): void
    {
        $this->phone = $phone;
    }

    public function isNull(): bool
    {
        return $this->first_name === null && $this->last_name === null && $this->email === null && $this->phone === null;
    }

    public function toArray(): array
    {
        return [
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
        ];
    }

    /**
     * Get the array that should be JSON serialized.
     * @return array
     */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }

    public function toHTML(): string
    {
        $name = EncodedHtmlString::encode(trim($this->first_name . ' ' . $this->last_name), false);
        $email = EncodedHtmlString::encode($this->email, false);
        $phone = EncodedHtmlString::encode($this->phone, false);

        return '<strong>' . $name . '</strong><br />'
            . '<a href="mailto:' . $email . '">' . $email . '</a><br />'
            . '<a href="tel:' . $phone . '">' . $phone . '</a><br />';
    }
}

