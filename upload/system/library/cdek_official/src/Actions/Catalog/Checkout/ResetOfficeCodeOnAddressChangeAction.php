<?php

namespace CDEK\Actions\Catalog\Checkout;

use CDEK\Helpers\LocationHelper;
use CDEK\RegistrySingleton;
use Session;

class ResetOfficeCodeOnAddressChangeAction
{
    final public function __invoke(array $address): void
    {
        /** @var Session $session */
        $session = RegistrySingleton::getInstance()->get('session');

        if (empty($session->data['cdek_office_code'])) {
            return;
        }

        if (($session->data['cdek_office_location'] ?? null) === LocationHelper::getAddressKey($address)) {
            return;
        }

        unset(
            $session->data['cdek_office_code'],
            $session->data['cdek_office_address'],
            $session->data['cdek_office_location'],
        );
    }
}
