<?php

namespace Billink\BillinkHyva\Plugin\Quote;

use Magento\Quote\Model\Quote\Payment as SubjectClass;

class PaymentPlugin extends PaymentUpdate
{
    public function afterSetMethod(
        SubjectClass $subject,
        SubjectClass $result,
        $method
    ) {
        // A payment can be built without a quote (e.g. Hyvä MethodList, or totals observers of other
        // payment modules); it is copied onto the quote's own payment later, which runs this plugin again.
        $quote = $subject->getQuote();
        $address = $quote?->getBillingAddress();
        if (!$address) {
            return $result;
        }
        $this->processPayment($subject, $address, $method);
        return $result;
    }
}
