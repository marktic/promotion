<?php

declare(strict_types=1);

return [
    'mkt_promotions.labels.title' => 'Promoții',
    'mkt_promotions.labels.title.singular' => 'Promoție',
    'mkt_promotions.labels.title.register' => 'Ai un cod de reducere?',
    'mkt_promotions.labels.add' => 'Adauga promoție',

    'mkt_promotions.labels.usage' => 'Utilizare',
    'mkt_promotions.labels.usage_limit' => 'Limită utilizare',
    'mkt_promotions.labels.exclusive' => 'Exclusiv',
    'mkt_promotions.labels.exclusive.help' => 'doar unul pe client',
    'mkt_promotions.labels.validity' => 'Valabilitate',
    'mkt_promotions.labels.valid_from' => 'De la',
    'mkt_promotions.labels.valid_to' => 'Pană la',

    'mkt_promotions.types.automatic' => 'Automată',
    'mkt_promotions.types.automatic.add' => 'Adaugă promoţie automată',

    'mkt_promotions.types.coupon_code' => 'Cupon reducere',
    'mkt_promotions.types.coupon_code.add' => 'Adaugă cupon reducere',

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
    'mkt_promotions.messages.form.usage_limit.bad' => 'Limita de utilizare trebuie să fie un număr pozitiv',
    'mkt_promotions.messages.form.valid_to.to-small' => 'Data de sfârșit trebuie să fie după data de început',
    'mkt_promotions.messages.form.amount.negative' => 'Valoarea nu poate fi negativă',
    'mkt_promotions.messages.form.code.bad-characters' => 'Codul nu poate conține apostrof, backslash sau semnul întrebării',
    'mkt_promotions.messages.form.code.numeric' => 'Codul nu poate fi un număr, precum 20 sau 1E5. Adăugați cel puțin încă o literă',
];
