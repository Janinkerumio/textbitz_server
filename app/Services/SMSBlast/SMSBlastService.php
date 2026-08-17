<?php

namespace App\Services\SMSBlast;

class SMSBlastService extends SMSGateway
{
    use SMSBlastRecipients, SMSBlastTextAndString;
}
