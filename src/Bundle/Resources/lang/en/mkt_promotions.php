<?php

declare(strict_types=1);

return [
    'mkt_promotions.labels.title' => 'Promotions',
    'mkt_promotions.labels.title.singular' => 'Promotion',
    'mkt_promotions.labels.title.register' => 'Ai un cod de reducere?',
    'mkt_promotions.labels.add' => 'Add promotion',

    'mkt_promotions.labels.usage' => 'Usage',
    'mkt_promotions.labels.usage_limit' => 'Limită utilizare',
    'mkt_promotions.labels.exclusive' => 'Exclusive',
    'mkt_promotions.labels.exclusive.help' => 'doar unul pe client',
    'mkt_promotions.labels.validity' => 'Validity',
    'mkt_promotions.labels.valid_from' => 'From',
    'mkt_promotions.labels.valid_to' => 'To',

    'mkt_promotions.labels.type.amount' => 'Modificare suma',
    'mkt_promotions.labels.type.fixed' => 'Suma exacta',
    'mkt_promotions.labels.type.percentage' => 'Modificare procentuala',

    'mkt_promotions.labels.form.register-btn' => 'Adaugă cod de discount',
    'mkt_promotions.labels.form.add-btn' => 'Aplică cod',
    'mkt_promotions.labels.form.cumulative' => 'Reducere cumulativa',

    'mkt_promotions.messages.add' => 'Cod salvat',
    'mkt_promotions.messages.update' => 'Cod salvat',
    'mkt_promotions.messages.delete' => 'Cod stears',
    'mkt_promotions.messages.delete.entries_exits' => 'Codurile de discount care au fost folosite nu pot fi șterse!',
    'mkt_promotions.messages.dnx' => 'Nu există coduri de discount',

    'mkt_promotions.messages.recalculate' => 'Numar de folosiri recalculat',

    'mkt_promotions.messages.form.code.exists' => 'Cod existent. Va rugam sa folositi un cod unic.',
    'mkt_promotions.messages.form.quantity.bad' => '',
    'mkt_promotions.messages.form.amount.nan' => 'Valoarea trebuie să fie numerica',
    'mkt_promotions.messages.form.amount.percentage-toobig' => 'Valoarea procentuala poate fi intre 0 si 100',
    'mkt_promotions.messages.form.register.success' => 'Codul de discount a fost adaugat cu succes',

    'mkt_promotions.messages.entry-remove.dnx' => 'Eroare stergere discount. Cod de discount invalid',
    'mkt_promotions.messages.entry-remove.success' => 'Discount sters cu succes',
    'mkt_promotions.messages.form.usage_limit.bad' => 'The usage limit must be zero or more',
    'mkt_promotions.messages.form.valid_to.to-small' => 'The end date must be after the start date',
    'mkt_promotions.messages.form.amount.negative' => 'The amount cannot be negative',
    'mkt_promotions.messages.form.code.bad-characters' => 'The code cannot contain apostrophes, backslashes or question marks',
    'mkt_promotions.messages.form.code.numeric' => 'The code cannot be a number, such as 20 or 1E5. Add at least one more letter',
];
