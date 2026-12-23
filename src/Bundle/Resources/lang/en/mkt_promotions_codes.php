<?php

declare(strict_types=1);

return [
    'mkt_promotion_codes.labels.title' => 'Coduri promoţie',
    'mkt_promotion_codes.labels.title.singular' => 'Cod promoţie',

    'mkt_promotion_codes.messages.form.register.success' => 'Reducere aplicata cu success',
    'mkt_promotion_codes.messages.form.register.empty' => 'Trebuie sa completati un cod pentru discount',
    'mkt_promotion_codes.messages.form.register.dnx' => 'Cod inexistent',
    'mkt_promotion_codes.messages.form.register.bad-race' => 'Cod invalid pentru aceasta cursă.',
    'mkt_promotion_codes.messages.form.register.bad-date' => 'Perioada de valabilitate pentru codul introdus a expirat.',
    'mkt_promotion_codes.messages.form.register.bad-count' => 'Codul introdus a depasit numarul maxim de folosiri.',
    'mkt_promotion_codes.messages.form.register.non-cumulative' => 'Acest discount nu se poate aplica daca există deja alte discounturi aplicate.',
    'mkt_promotion_codes.messages.form.code.exists' => 'The code already exists. Please use a unique code.',
    'mkt_promotion_codes.messages.form.usage_limit.bad' => 'The usage limit must be zero or more',
    'mkt_promotion_codes.messages.form.valid_to.to-small' => 'The end date must be after the start date',
    'mkt_promotion_codes.messages.form.code.bad-characters' => 'The code cannot contain apostrophes, backslashes or question marks',
    'mkt_promotion_codes.messages.form.code.numeric' => 'The code cannot be a number, such as 20 or 1E5. Add at least one more letter',
];
