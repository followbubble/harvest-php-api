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

class InvoiceNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \JoliCode\Harvest\Api\Model\Invoice::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \JoliCode\Harvest\Api\Model\Invoice::class === $data::class;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \JoliCode\Harvest\Api\Model\Invoice();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('amount', $data) && \is_int($data['amount'])) {
            $data['amount'] = (float) $data['amount'];
        }
        if (\array_key_exists('due_amount', $data) && \is_int($data['due_amount'])) {
            $data['due_amount'] = (float) $data['due_amount'];
        }
        if (\array_key_exists('tax', $data) && \is_int($data['tax'])) {
            $data['tax'] = (float) $data['tax'];
        }
        if (\array_key_exists('tax_amount', $data) && \is_int($data['tax_amount'])) {
            $data['tax_amount'] = (float) $data['tax_amount'];
        }
        if (\array_key_exists('tax2', $data) && \is_int($data['tax2'])) {
            $data['tax2'] = (float) $data['tax2'];
        }
        if (\array_key_exists('tax2_amount', $data) && \is_int($data['tax2_amount'])) {
            $data['tax2_amount'] = (float) $data['tax2_amount'];
        }
        if (\array_key_exists('discount', $data) && \is_int($data['discount'])) {
            $data['discount'] = (float) $data['discount'];
        }
        if (\array_key_exists('discount_amount', $data) && \is_int($data['discount_amount'])) {
            $data['discount_amount'] = (float) $data['discount_amount'];
        }
        if (\array_key_exists('id', $data) && null !== $data['id']) {
            $object->setId($data['id']);
            unset($data['id']);
        } elseif (\array_key_exists('id', $data) && null === $data['id']) {
            $object->setId(null);
            unset($data['id']);
        }
        if (\array_key_exists('client', $data) && null !== $data['client']) {
            $object->setClient($this->denormalizer->denormalize($data['client'], \JoliCode\Harvest\Api\Model\InvoiceClient::class, 'json', $context));
            unset($data['client']);
        } elseif (\array_key_exists('client', $data) && null === $data['client']) {
            $object->setClient(null);
            unset($data['client']);
        }
        if (\array_key_exists('line_items', $data) && null !== $data['line_items']) {
            $values = [];
            foreach ($data['line_items'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \JoliCode\Harvest\Api\Model\InvoiceLineItem::class, 'json', $context);
            }
            $object->setLineItems($values);
            unset($data['line_items']);
        } elseif (\array_key_exists('line_items', $data) && null === $data['line_items']) {
            $object->setLineItems(null);
            unset($data['line_items']);
        }
        if (\array_key_exists('estimate', $data) && null !== $data['estimate']) {
            $object->setEstimate($this->denormalizer->denormalize($data['estimate'], \JoliCode\Harvest\Api\Model\InvoiceEstimate::class, 'json', $context));
            unset($data['estimate']);
        } elseif (\array_key_exists('estimate', $data) && null === $data['estimate']) {
            $object->setEstimate(null);
            unset($data['estimate']);
        }
        if (\array_key_exists('retainer', $data) && null !== $data['retainer']) {
            $object->setRetainer($this->denormalizer->denormalize($data['retainer'], \JoliCode\Harvest\Api\Model\InvoiceRetainer::class, 'json', $context));
            unset($data['retainer']);
        } elseif (\array_key_exists('retainer', $data) && null === $data['retainer']) {
            $object->setRetainer(null);
            unset($data['retainer']);
        }
        if (\array_key_exists('creator', $data) && null !== $data['creator']) {
            $object->setCreator($this->denormalizer->denormalize($data['creator'], \JoliCode\Harvest\Api\Model\InvoiceCreator::class, 'json', $context));
            unset($data['creator']);
        } elseif (\array_key_exists('creator', $data) && null === $data['creator']) {
            $object->setCreator(null);
            unset($data['creator']);
        }
        if (\array_key_exists('client_key', $data) && null !== $data['client_key']) {
            $object->setClientKey($data['client_key']);
            unset($data['client_key']);
        } elseif (\array_key_exists('client_key', $data) && null === $data['client_key']) {
            $object->setClientKey(null);
            unset($data['client_key']);
        }
        if (\array_key_exists('number', $data) && null !== $data['number']) {
            $object->setNumber($data['number']);
            unset($data['number']);
        } elseif (\array_key_exists('number', $data) && null === $data['number']) {
            $object->setNumber(null);
            unset($data['number']);
        }
        if (\array_key_exists('purchase_order', $data) && null !== $data['purchase_order']) {
            $object->setPurchaseOrder($data['purchase_order']);
            unset($data['purchase_order']);
        } elseif (\array_key_exists('purchase_order', $data) && null === $data['purchase_order']) {
            $object->setPurchaseOrder(null);
            unset($data['purchase_order']);
        }
        if (\array_key_exists('amount', $data) && null !== $data['amount']) {
            $object->setAmount($data['amount']);
            unset($data['amount']);
        } elseif (\array_key_exists('amount', $data) && null === $data['amount']) {
            $object->setAmount(null);
            unset($data['amount']);
        }
        if (\array_key_exists('due_amount', $data) && null !== $data['due_amount']) {
            $object->setDueAmount($data['due_amount']);
            unset($data['due_amount']);
        } elseif (\array_key_exists('due_amount', $data) && null === $data['due_amount']) {
            $object->setDueAmount(null);
            unset($data['due_amount']);
        }
        if (\array_key_exists('tax', $data) && null !== $data['tax']) {
            $object->setTax($data['tax']);
            unset($data['tax']);
        } elseif (\array_key_exists('tax', $data) && null === $data['tax']) {
            $object->setTax(null);
            unset($data['tax']);
        }
        if (\array_key_exists('tax_amount', $data) && null !== $data['tax_amount']) {
            $object->setTaxAmount($data['tax_amount']);
            unset($data['tax_amount']);
        } elseif (\array_key_exists('tax_amount', $data) && null === $data['tax_amount']) {
            $object->setTaxAmount(null);
            unset($data['tax_amount']);
        }
        if (\array_key_exists('tax2', $data) && null !== $data['tax2']) {
            $object->setTax2($data['tax2']);
            unset($data['tax2']);
        } elseif (\array_key_exists('tax2', $data) && null === $data['tax2']) {
            $object->setTax2(null);
            unset($data['tax2']);
        }
        if (\array_key_exists('tax2_amount', $data) && null !== $data['tax2_amount']) {
            $object->setTax2Amount($data['tax2_amount']);
            unset($data['tax2_amount']);
        } elseif (\array_key_exists('tax2_amount', $data) && null === $data['tax2_amount']) {
            $object->setTax2Amount(null);
            unset($data['tax2_amount']);
        }
        if (\array_key_exists('discount', $data) && null !== $data['discount']) {
            $object->setDiscount($data['discount']);
            unset($data['discount']);
        } elseif (\array_key_exists('discount', $data) && null === $data['discount']) {
            $object->setDiscount(null);
            unset($data['discount']);
        }
        if (\array_key_exists('discount_amount', $data) && null !== $data['discount_amount']) {
            $object->setDiscountAmount($data['discount_amount']);
            unset($data['discount_amount']);
        } elseif (\array_key_exists('discount_amount', $data) && null === $data['discount_amount']) {
            $object->setDiscountAmount(null);
            unset($data['discount_amount']);
        }
        if (\array_key_exists('subject', $data) && null !== $data['subject']) {
            $object->setSubject($data['subject']);
            unset($data['subject']);
        } elseif (\array_key_exists('subject', $data) && null === $data['subject']) {
            $object->setSubject(null);
            unset($data['subject']);
        }
        if (\array_key_exists('notes', $data) && null !== $data['notes']) {
            $object->setNotes($data['notes']);
            unset($data['notes']);
        } elseif (\array_key_exists('notes', $data) && null === $data['notes']) {
            $object->setNotes(null);
            unset($data['notes']);
        }
        if (\array_key_exists('currency', $data) && null !== $data['currency']) {
            $object->setCurrency($data['currency']);
            unset($data['currency']);
        } elseif (\array_key_exists('currency', $data) && null === $data['currency']) {
            $object->setCurrency(null);
            unset($data['currency']);
        }
        if (\array_key_exists('state', $data) && null !== $data['state']) {
            $object->setState($data['state']);
            unset($data['state']);
        } elseif (\array_key_exists('state', $data) && null === $data['state']) {
            $object->setState(null);
            unset($data['state']);
        }
        if (\array_key_exists('period_start', $data) && null !== $data['period_start']) {
            $date = \DateTime::createFromFormat('Y-m-d', $data['period_start']);
            if (false === $date) {
                throw new \JoliCode\Harvest\Api\Runtime\Normalizer\InvalidDateException($data['period_start'], 'Y-m-d');
            }
            $object->setPeriodStart($date->setTime(0, 0, 0));
            unset($data['period_start']);
        } elseif (\array_key_exists('period_start', $data) && null === $data['period_start']) {
            $object->setPeriodStart(null);
            unset($data['period_start']);
        }
        if (\array_key_exists('period_end', $data) && null !== $data['period_end']) {
            $date_1 = \DateTime::createFromFormat('Y-m-d', $data['period_end']);
            if (false === $date_1) {
                throw new \JoliCode\Harvest\Api\Runtime\Normalizer\InvalidDateException($data['period_end'], 'Y-m-d');
            }
            $object->setPeriodEnd($date_1->setTime(0, 0, 0));
            unset($data['period_end']);
        } elseif (\array_key_exists('period_end', $data) && null === $data['period_end']) {
            $object->setPeriodEnd(null);
            unset($data['period_end']);
        }
        if (\array_key_exists('issue_date', $data) && null !== $data['issue_date']) {
            $date_2 = \DateTime::createFromFormat('Y-m-d', $data['issue_date']);
            if (false === $date_2) {
                throw new \JoliCode\Harvest\Api\Runtime\Normalizer\InvalidDateException($data['issue_date'], 'Y-m-d');
            }
            $object->setIssueDate($date_2->setTime(0, 0, 0));
            unset($data['issue_date']);
        } elseif (\array_key_exists('issue_date', $data) && null === $data['issue_date']) {
            $object->setIssueDate(null);
            unset($data['issue_date']);
        }
        if (\array_key_exists('due_date', $data) && null !== $data['due_date']) {
            $date_3 = \DateTime::createFromFormat('Y-m-d', $data['due_date']);
            if (false === $date_3) {
                throw new \JoliCode\Harvest\Api\Runtime\Normalizer\InvalidDateException($data['due_date'], 'Y-m-d');
            }
            $object->setDueDate($date_3->setTime(0, 0, 0));
            unset($data['due_date']);
        } elseif (\array_key_exists('due_date', $data) && null === $data['due_date']) {
            $object->setDueDate(null);
            unset($data['due_date']);
        }
        if (\array_key_exists('payment_term', $data) && null !== $data['payment_term']) {
            $object->setPaymentTerm($data['payment_term']);
            unset($data['payment_term']);
        } elseif (\array_key_exists('payment_term', $data) && null === $data['payment_term']) {
            $object->setPaymentTerm(null);
            unset($data['payment_term']);
        }
        if (\array_key_exists('payment_options', $data) && null !== $data['payment_options']) {
            $values_1 = [];
            foreach ($data['payment_options'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setPaymentOptions($values_1);
            unset($data['payment_options']);
        } elseif (\array_key_exists('payment_options', $data) && null === $data['payment_options']) {
            $object->setPaymentOptions(null);
            unset($data['payment_options']);
        }
        if (\array_key_exists('sent_at', $data) && null !== $data['sent_at']) {
            $date_4 = \DateTime::createFromFormat('Y-m-d\TH:i:s\Z', $data['sent_at']);
            if (false === $date_4) {
                throw new \JoliCode\Harvest\Api\Runtime\Normalizer\InvalidDateException($data['sent_at'], 'Y-m-d\TH:i:s\Z');
            }
            $object->setSentAt($date_4);
            unset($data['sent_at']);
        } elseif (\array_key_exists('sent_at', $data) && null === $data['sent_at']) {
            $object->setSentAt(null);
            unset($data['sent_at']);
        }
        if (\array_key_exists('paid_at', $data) && null !== $data['paid_at']) {
            $date_5 = \DateTime::createFromFormat('Y-m-d\TH:i:s\Z', $data['paid_at']);
            if (false === $date_5) {
                throw new \JoliCode\Harvest\Api\Runtime\Normalizer\InvalidDateException($data['paid_at'], 'Y-m-d\TH:i:s\Z');
            }
            $object->setPaidAt($date_5);
            unset($data['paid_at']);
        } elseif (\array_key_exists('paid_at', $data) && null === $data['paid_at']) {
            $object->setPaidAt(null);
            unset($data['paid_at']);
        }
        if (\array_key_exists('paid_date', $data) && null !== $data['paid_date']) {
            $date_6 = \DateTime::createFromFormat('Y-m-d', $data['paid_date']);
            if (false === $date_6) {
                throw new \JoliCode\Harvest\Api\Runtime\Normalizer\InvalidDateException($data['paid_date'], 'Y-m-d');
            }
            $object->setPaidDate($date_6->setTime(0, 0, 0));
            unset($data['paid_date']);
        } elseif (\array_key_exists('paid_date', $data) && null === $data['paid_date']) {
            $object->setPaidDate(null);
            unset($data['paid_date']);
        }
        if (\array_key_exists('closed_at', $data) && null !== $data['closed_at']) {
            $date_7 = \DateTime::createFromFormat('Y-m-d\TH:i:s\Z', $data['closed_at']);
            if (false === $date_7) {
                throw new \JoliCode\Harvest\Api\Runtime\Normalizer\InvalidDateException($data['closed_at'], 'Y-m-d\TH:i:s\Z');
            }
            $object->setClosedAt($date_7);
            unset($data['closed_at']);
        } elseif (\array_key_exists('closed_at', $data) && null === $data['closed_at']) {
            $object->setClosedAt(null);
            unset($data['closed_at']);
        }
        if (\array_key_exists('recurring_invoice_id', $data) && null !== $data['recurring_invoice_id']) {
            $object->setRecurringInvoiceId($data['recurring_invoice_id']);
            unset($data['recurring_invoice_id']);
        } elseif (\array_key_exists('recurring_invoice_id', $data) && null === $data['recurring_invoice_id']) {
            $object->setRecurringInvoiceId(null);
            unset($data['recurring_invoice_id']);
        }
        if (\array_key_exists('created_at', $data) && null !== $data['created_at']) {
            $date_8 = \DateTime::createFromFormat('Y-m-d\TH:i:s\Z', $data['created_at']);
            if (false === $date_8) {
                throw new \JoliCode\Harvest\Api\Runtime\Normalizer\InvalidDateException($data['created_at'], 'Y-m-d\TH:i:s\Z');
            }
            $object->setCreatedAt($date_8);
            unset($data['created_at']);
        } elseif (\array_key_exists('created_at', $data) && null === $data['created_at']) {
            $object->setCreatedAt(null);
            unset($data['created_at']);
        }
        if (\array_key_exists('updated_at', $data) && null !== $data['updated_at']) {
            $date_9 = \DateTime::createFromFormat('Y-m-d\TH:i:s\Z', $data['updated_at']);
            if (false === $date_9) {
                throw new \JoliCode\Harvest\Api\Runtime\Normalizer\InvalidDateException($data['updated_at'], 'Y-m-d\TH:i:s\Z');
            }
            $object->setUpdatedAt($date_9);
            unset($data['updated_at']);
        } elseif (\array_key_exists('updated_at', $data) && null === $data['updated_at']) {
            $object->setUpdatedAt(null);
            unset($data['updated_at']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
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
        if ($data->isInitialized('client') && null !== $data->getClient()) {
            $dataArray['client'] = null === $data->getClient() ? null : new \JoliCode\Harvest\Api\Runtime\JsonObject($this->normalizer->normalize($data->getClient(), 'json', $context));
        }
        if ($data->isInitialized('lineItems') && null !== $data->getLineItems()) {
            $values = [];
            foreach ($data->getLineItems() as $value) {
                $values[] = null === $value ? null : new \JoliCode\Harvest\Api\Runtime\JsonObject($this->normalizer->normalize($value, 'json', $context));
            }
            $dataArray['line_items'] = $values;
        }
        if ($data->isInitialized('estimate') && null !== $data->getEstimate()) {
            $dataArray['estimate'] = null === $data->getEstimate() ? null : new \JoliCode\Harvest\Api\Runtime\JsonObject($this->normalizer->normalize($data->getEstimate(), 'json', $context));
        }
        if ($data->isInitialized('retainer') && null !== $data->getRetainer()) {
            $dataArray['retainer'] = null === $data->getRetainer() ? null : new \JoliCode\Harvest\Api\Runtime\JsonObject($this->normalizer->normalize($data->getRetainer(), 'json', $context));
        }
        if ($data->isInitialized('creator') && null !== $data->getCreator()) {
            $dataArray['creator'] = null === $data->getCreator() ? null : new \JoliCode\Harvest\Api\Runtime\JsonObject($this->normalizer->normalize($data->getCreator(), 'json', $context));
        }
        if ($data->isInitialized('clientKey') && null !== $data->getClientKey()) {
            $dataArray['client_key'] = $data->getClientKey();
        }
        if ($data->isInitialized('number') && null !== $data->getNumber()) {
            $dataArray['number'] = $data->getNumber();
        }
        if ($data->isInitialized('purchaseOrder') && null !== $data->getPurchaseOrder()) {
            $dataArray['purchase_order'] = $data->getPurchaseOrder();
        }
        if ($data->isInitialized('amount') && null !== $data->getAmount()) {
            $dataArray['amount'] = $data->getAmount();
        }
        if ($data->isInitialized('dueAmount') && null !== $data->getDueAmount()) {
            $dataArray['due_amount'] = $data->getDueAmount();
        }
        if ($data->isInitialized('tax') && null !== $data->getTax()) {
            $dataArray['tax'] = $data->getTax();
        }
        if ($data->isInitialized('taxAmount') && null !== $data->getTaxAmount()) {
            $dataArray['tax_amount'] = $data->getTaxAmount();
        }
        if ($data->isInitialized('tax2') && null !== $data->getTax2()) {
            $dataArray['tax2'] = $data->getTax2();
        }
        if ($data->isInitialized('tax2Amount') && null !== $data->getTax2Amount()) {
            $dataArray['tax2_amount'] = $data->getTax2Amount();
        }
        if ($data->isInitialized('discount') && null !== $data->getDiscount()) {
            $dataArray['discount'] = $data->getDiscount();
        }
        if ($data->isInitialized('discountAmount') && null !== $data->getDiscountAmount()) {
            $dataArray['discount_amount'] = $data->getDiscountAmount();
        }
        if ($data->isInitialized('subject') && null !== $data->getSubject()) {
            $dataArray['subject'] = $data->getSubject();
        }
        if ($data->isInitialized('notes') && null !== $data->getNotes()) {
            $dataArray['notes'] = $data->getNotes();
        }
        if ($data->isInitialized('currency') && null !== $data->getCurrency()) {
            $dataArray['currency'] = $data->getCurrency();
        }
        if ($data->isInitialized('state') && null !== $data->getState()) {
            $dataArray['state'] = $data->getState();
        }
        if ($data->isInitialized('periodStart') && null !== $data->getPeriodStart()) {
            $dataArray['period_start'] = $data->getPeriodStart()?->format('Y-m-d');
        }
        if ($data->isInitialized('periodEnd') && null !== $data->getPeriodEnd()) {
            $dataArray['period_end'] = $data->getPeriodEnd()?->format('Y-m-d');
        }
        if ($data->isInitialized('issueDate') && null !== $data->getIssueDate()) {
            $dataArray['issue_date'] = $data->getIssueDate()?->format('Y-m-d');
        }
        if ($data->isInitialized('dueDate') && null !== $data->getDueDate()) {
            $dataArray['due_date'] = $data->getDueDate()?->format('Y-m-d');
        }
        if ($data->isInitialized('paymentTerm') && null !== $data->getPaymentTerm()) {
            $dataArray['payment_term'] = $data->getPaymentTerm();
        }
        if ($data->isInitialized('paymentOptions') && null !== $data->getPaymentOptions()) {
            $values_1 = [];
            foreach ($data->getPaymentOptions() as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['payment_options'] = $values_1;
        }
        if ($data->isInitialized('sentAt') && null !== $data->getSentAt()) {
            $dataArray['sent_at'] = $data->getSentAt()?->format('Y-m-d\TH:i:s\Z');
        }
        if ($data->isInitialized('paidAt') && null !== $data->getPaidAt()) {
            $dataArray['paid_at'] = $data->getPaidAt()?->format('Y-m-d\TH:i:s\Z');
        }
        if ($data->isInitialized('paidDate') && null !== $data->getPaidDate()) {
            $dataArray['paid_date'] = $data->getPaidDate()?->format('Y-m-d');
        }
        if ($data->isInitialized('closedAt') && null !== $data->getClosedAt()) {
            $dataArray['closed_at'] = $data->getClosedAt()?->format('Y-m-d\TH:i:s\Z');
        }
        if ($data->isInitialized('recurringInvoiceId') && null !== $data->getRecurringInvoiceId()) {
            $dataArray['recurring_invoice_id'] = $data->getRecurringInvoiceId();
        }
        if ($data->isInitialized('createdAt') && null !== $data->getCreatedAt()) {
            $dataArray['created_at'] = $data->getCreatedAt()?->format('Y-m-d\TH:i:s\Z');
        }
        if ($data->isInitialized('updatedAt') && null !== $data->getUpdatedAt()) {
            $dataArray['updated_at'] = $data->getUpdatedAt()?->format('Y-m-d\TH:i:s\Z');
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }

        return $dataArray;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [\JoliCode\Harvest\Api\Model\Invoice::class => false];
    }
}
