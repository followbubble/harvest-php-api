<?php

/*
 * This file is part of JoliCode's Harvest PHP API project.
 *
 * (c) JoliCode <coucou@jolicode.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JoliCode\Harvest\Api\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use JoliCode\Harvest\Api\Runtime\Normalizer\CheckArray;
use JoliCode\Harvest\Api\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class InvoiceMessageNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \JoliCode\Harvest\Api\Model\InvoiceMessage::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \JoliCode\Harvest\Api\Model\InvoiceMessage::class === $data::class;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \JoliCode\Harvest\Api\Model\InvoiceMessage();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('include_link_to_client_invoice', $data) && \is_int($data['include_link_to_client_invoice'])) {
            $data['include_link_to_client_invoice'] = (bool) $data['include_link_to_client_invoice'];
        }
        if (\array_key_exists('attach_pdf', $data) && \is_int($data['attach_pdf'])) {
            $data['attach_pdf'] = (bool) $data['attach_pdf'];
        }
        if (\array_key_exists('send_me_a_copy', $data) && \is_int($data['send_me_a_copy'])) {
            $data['send_me_a_copy'] = (bool) $data['send_me_a_copy'];
        }
        if (\array_key_exists('thank_you', $data) && \is_int($data['thank_you'])) {
            $data['thank_you'] = (bool) $data['thank_you'];
        }
        if (\array_key_exists('reminder', $data) && \is_int($data['reminder'])) {
            $data['reminder'] = (bool) $data['reminder'];
        }
        if (\array_key_exists('id', $data) && null !== $data['id']) {
            $object->setId($data['id']);
            unset($data['id']);
        } elseif (\array_key_exists('id', $data) && null === $data['id']) {
            $object->setId(null);
            unset($data['id']);
        }
        if (\array_key_exists('sent_by', $data) && null !== $data['sent_by']) {
            $object->setSentBy($data['sent_by']);
            unset($data['sent_by']);
        } elseif (\array_key_exists('sent_by', $data) && null === $data['sent_by']) {
            $object->setSentBy(null);
            unset($data['sent_by']);
        }
        if (\array_key_exists('sent_by_email', $data) && null !== $data['sent_by_email']) {
            $object->setSentByEmail($data['sent_by_email']);
            unset($data['sent_by_email']);
        } elseif (\array_key_exists('sent_by_email', $data) && null === $data['sent_by_email']) {
            $object->setSentByEmail(null);
            unset($data['sent_by_email']);
        }
        if (\array_key_exists('sent_from', $data) && null !== $data['sent_from']) {
            $object->setSentFrom($data['sent_from']);
            unset($data['sent_from']);
        } elseif (\array_key_exists('sent_from', $data) && null === $data['sent_from']) {
            $object->setSentFrom(null);
            unset($data['sent_from']);
        }
        if (\array_key_exists('sent_from_email', $data) && null !== $data['sent_from_email']) {
            $object->setSentFromEmail($data['sent_from_email']);
            unset($data['sent_from_email']);
        } elseif (\array_key_exists('sent_from_email', $data) && null === $data['sent_from_email']) {
            $object->setSentFromEmail(null);
            unset($data['sent_from_email']);
        }
        if (\array_key_exists('recipients', $data) && null !== $data['recipients']) {
            $values = [];
            foreach ($data['recipients'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \JoliCode\Harvest\Api\Model\InvoiceMessageRecipient::class, 'json', $context);
            }
            $object->setRecipients($values);
            unset($data['recipients']);
        } elseif (\array_key_exists('recipients', $data) && null === $data['recipients']) {
            $object->setRecipients(null);
            unset($data['recipients']);
        }
        if (\array_key_exists('subject', $data) && null !== $data['subject']) {
            $object->setSubject($data['subject']);
            unset($data['subject']);
        } elseif (\array_key_exists('subject', $data) && null === $data['subject']) {
            $object->setSubject(null);
            unset($data['subject']);
        }
        if (\array_key_exists('body', $data) && null !== $data['body']) {
            $object->setBody($data['body']);
            unset($data['body']);
        } elseif (\array_key_exists('body', $data) && null === $data['body']) {
            $object->setBody(null);
            unset($data['body']);
        }
        if (\array_key_exists('include_link_to_client_invoice', $data) && null !== $data['include_link_to_client_invoice']) {
            $object->setIncludeLinkToClientInvoice($data['include_link_to_client_invoice']);
            unset($data['include_link_to_client_invoice']);
        } elseif (\array_key_exists('include_link_to_client_invoice', $data) && null === $data['include_link_to_client_invoice']) {
            $object->setIncludeLinkToClientInvoice(null);
            unset($data['include_link_to_client_invoice']);
        }
        if (\array_key_exists('attach_pdf', $data) && null !== $data['attach_pdf']) {
            $object->setAttachPdf($data['attach_pdf']);
            unset($data['attach_pdf']);
        } elseif (\array_key_exists('attach_pdf', $data) && null === $data['attach_pdf']) {
            $object->setAttachPdf(null);
            unset($data['attach_pdf']);
        }
        if (\array_key_exists('send_me_a_copy', $data) && null !== $data['send_me_a_copy']) {
            $object->setSendMeACopy($data['send_me_a_copy']);
            unset($data['send_me_a_copy']);
        } elseif (\array_key_exists('send_me_a_copy', $data) && null === $data['send_me_a_copy']) {
            $object->setSendMeACopy(null);
            unset($data['send_me_a_copy']);
        }
        if (\array_key_exists('thank_you', $data) && null !== $data['thank_you']) {
            $object->setThankYou($data['thank_you']);
            unset($data['thank_you']);
        } elseif (\array_key_exists('thank_you', $data) && null === $data['thank_you']) {
            $object->setThankYou(null);
            unset($data['thank_you']);
        }
        if (\array_key_exists('event_type', $data) && null !== $data['event_type']) {
            $object->setEventType($data['event_type']);
            unset($data['event_type']);
        } elseif (\array_key_exists('event_type', $data) && null === $data['event_type']) {
            $object->setEventType(null);
            unset($data['event_type']);
        }
        if (\array_key_exists('reminder', $data) && null !== $data['reminder']) {
            $object->setReminder($data['reminder']);
            unset($data['reminder']);
        } elseif (\array_key_exists('reminder', $data) && null === $data['reminder']) {
            $object->setReminder(null);
            unset($data['reminder']);
        }
        if (\array_key_exists('send_reminder_on', $data) && null !== $data['send_reminder_on']) {
            $date = \DateTime::createFromFormat('Y-m-d', $data['send_reminder_on']);
            if (false === $date) {
                throw new \JoliCode\Harvest\Api\Runtime\Normalizer\InvalidDateException($data['send_reminder_on'], 'Y-m-d');
            }
            $object->setSendReminderOn($date->setTime(0, 0, 0));
            unset($data['send_reminder_on']);
        } elseif (\array_key_exists('send_reminder_on', $data) && null === $data['send_reminder_on']) {
            $object->setSendReminderOn(null);
            unset($data['send_reminder_on']);
        }
        if (\array_key_exists('created_at', $data) && null !== $data['created_at']) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:s\Z', $data['created_at']);
            if (false === $date_1) {
                throw new \JoliCode\Harvest\Api\Runtime\Normalizer\InvalidDateException($data['created_at'], 'Y-m-d\TH:i:s\Z');
            }
            $object->setCreatedAt($date_1);
            unset($data['created_at']);
        } elseif (\array_key_exists('created_at', $data) && null === $data['created_at']) {
            $object->setCreatedAt(null);
            unset($data['created_at']);
        }
        if (\array_key_exists('updated_at', $data) && null !== $data['updated_at']) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:s\Z', $data['updated_at']);
            if (false === $date_2) {
                throw new \JoliCode\Harvest\Api\Runtime\Normalizer\InvalidDateException($data['updated_at'], 'Y-m-d\TH:i:s\Z');
            }
            $object->setUpdatedAt($date_2);
            unset($data['updated_at']);
        } elseif (\array_key_exists('updated_at', $data) && null === $data['updated_at']) {
            $object->setUpdatedAt(null);
            unset($data['updated_at']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }

        return $object;
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('id') && null !== $data->getId()) {
            $dataArray['id'] = $data->getId();
        }
        if ($data->isInitialized('sentBy') && null !== $data->getSentBy()) {
            $dataArray['sent_by'] = $data->getSentBy();
        }
        if ($data->isInitialized('sentByEmail') && null !== $data->getSentByEmail()) {
            $dataArray['sent_by_email'] = $data->getSentByEmail();
        }
        if ($data->isInitialized('sentFrom') && null !== $data->getSentFrom()) {
            $dataArray['sent_from'] = $data->getSentFrom();
        }
        if ($data->isInitialized('sentFromEmail') && null !== $data->getSentFromEmail()) {
            $dataArray['sent_from_email'] = $data->getSentFromEmail();
        }
        if ($data->isInitialized('recipients') && null !== $data->getRecipients()) {
            $values = [];
            foreach ($data->getRecipients() as $value) {
                $values[] = null === $value ? null : new \JoliCode\Harvest\Api\Runtime\JsonObject($this->normalizer->normalize($value, 'json', $context));
            }
            $dataArray['recipients'] = $values;
        }
        if ($data->isInitialized('subject') && null !== $data->getSubject()) {
            $dataArray['subject'] = $data->getSubject();
        }
        if ($data->isInitialized('body') && null !== $data->getBody()) {
            $dataArray['body'] = $data->getBody();
        }
        if ($data->isInitialized('includeLinkToClientInvoice') && null !== $data->getIncludeLinkToClientInvoice()) {
            $dataArray['include_link_to_client_invoice'] = $data->getIncludeLinkToClientInvoice();
        }
        if ($data->isInitialized('attachPdf') && null !== $data->getAttachPdf()) {
            $dataArray['attach_pdf'] = $data->getAttachPdf();
        }
        if ($data->isInitialized('sendMeACopy') && null !== $data->getSendMeACopy()) {
            $dataArray['send_me_a_copy'] = $data->getSendMeACopy();
        }
        if ($data->isInitialized('thankYou') && null !== $data->getThankYou()) {
            $dataArray['thank_you'] = $data->getThankYou();
        }
        if ($data->isInitialized('eventType') && null !== $data->getEventType()) {
            $dataArray['event_type'] = $data->getEventType();
        }
        if ($data->isInitialized('reminder') && null !== $data->getReminder()) {
            $dataArray['reminder'] = $data->getReminder();
        }
        if ($data->isInitialized('sendReminderOn') && null !== $data->getSendReminderOn()) {
            $dataArray['send_reminder_on'] = $data->getSendReminderOn()?->format('Y-m-d');
        }
        if ($data->isInitialized('createdAt') && null !== $data->getCreatedAt()) {
            $dataArray['created_at'] = $data->getCreatedAt()?->format('Y-m-d\TH:i:s\Z');
        }
        if ($data->isInitialized('updatedAt') && null !== $data->getUpdatedAt()) {
            $dataArray['updated_at'] = $data->getUpdatedAt()?->format('Y-m-d\TH:i:s\Z');
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }

        return $dataArray;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [\JoliCode\Harvest\Api\Model\InvoiceMessage::class => false];
    }
}
