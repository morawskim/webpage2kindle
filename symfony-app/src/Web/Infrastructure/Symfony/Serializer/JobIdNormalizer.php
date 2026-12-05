<?php

namespace App\Web\Infrastructure\Symfony\Serializer;

use App\Job\Domain\JobId;
use Symfony\Component\Serializer\Exception\InvalidArgumentException;
use Symfony\Component\Serializer\Exception\NotNormalizableValueException;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class JobIdNormalizer implements NormalizerInterface, DenormalizerInterface
{
    /**
     * @return mixed[]|string|int|float|bool|\ArrayObject<array-key, mixed>|null \ArrayObject is used to make sure an empty object is encoded as an object not an array
     */
    public function normalize(mixed $object, ?string $format = null, array $context = []): float|array|\ArrayObject|bool|int|string|null
    {
        if (!$object instanceof JobId) {
            throw new InvalidArgumentException(sprintf('The object must be an instance of "%s".', JobId::class));
        }

        return (string) $object;
    }

    /**
     * @param array<string, mixed> $context
     */
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof JobId;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        if ('' === $data || null === $data) {
            throw NotNormalizableValueException::createForUnexpectedDataType('The data is either an empty string or null, you should pass a string that can be parsed as a JobId.', $data, ['string'], $context['deserialization_path'] ?? null, true);
        }

        return new JobId($data);
    }

    /**
     * @param array<string, mixed> $context
     */
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === JobId::class;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            JobId::class => true,
        ];
    }
}
