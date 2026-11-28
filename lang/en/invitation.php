<?php

return [
    'subject' => 'Please sign :template',
    'body' => <<<'TEXT'
        Hi there,

        :account invites you to sign ":template".

        [Review and sign]({{submitter.link}})

        Please reply to this email if you did not expect this.

        Thanks,
        :account

        TEXT,
];
