<?php

namespace App\Services\SMSBlast;

trait SMSBlastTextAndString
{
    protected static function prepareMessage(string $message, mixed $recipient): string
    {
        $contact = $recipient->id;

        $replacements = [
            '{name}' => $contact->contact_name,
            '{phone_number}' => $contact->phone_num,
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $message);
    }
}
