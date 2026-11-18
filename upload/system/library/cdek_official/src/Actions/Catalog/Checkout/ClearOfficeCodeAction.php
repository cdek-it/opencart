<?php

namespace CDEK\Actions\Catalog\Checkout;

use CDEK\RegistrySingleton;
use Session;

class ClearOfficeCodeAction
{
    final public function __invoke(): void
    {
        /** @var Session $session */
        $session = RegistrySingleton::getInstance()->get('session');

        if (empty($session->data['order_id'])) {
            return;
        }

        unset(
            $session->data['cdek_office_code'],
            $session->data['cdek_office_address'],
            $session->data['cdek_office_location'],
        );
    }
}
