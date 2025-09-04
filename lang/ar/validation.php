<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'يجب أن يقبل :attribute.',
    'accepted_if' => 'يجب أن يقبل :attribute عندما يكون :other هو :value.',
    'active_url' => 'ليس :attribute عنوان URL صالح.',
    'after' => 'يجب أن يكون :attribute تاريخاً لاحقاً لـ :date.',
    'after_or_equal' => 'يجب أن يكون :attribute تاريخاً لاحقاً أو مساوياً لـ :date.',
    'alpha' => 'يجب أن يحتوي :attribute فقط على حروف.',
    'alpha_dash' => 'يجب أن يحتوي :attribute فقط على حروف وأرقام وشرطات وتحديدات.',
    'alpha_num' => 'يجب أن يحتوي :attribute فقط على حروف وأرقام.',
    'array' => 'يجب أن يكون :attribute مصفوفة.',
    'before' => 'يجب أن يكون :attribute تاريخاً سابقاً لـ :date.',
    'before_or_equal' => 'يجب أن يكون :attribute تاريخاً سابقاً أو مساوياً لـ :date.',
    'between' => [
        'numeric' => 'يجب أن يكون :attribute بين :min و :max.',
        'file' => 'يجب أن يكون :attribute بين :min و :max كيلوبايت.',
        'string' => 'يجب أن يكون :attribute بين :min و :max حرفاً.',
        'array' => 'يجب أن يحتوي :attribute بين :min و :max عناصر.',
    ],
    'boolean' => 'يجب أن يكون حقل :attribute صحيحاً أو خاطئاً.',
    'confirmed' => 'تأكيد :attribute لا يطابق.',
    'current_password' => 'كلمة المرور غير صحيحة.',
    'date' => 'ليس :attribute تاريخاً صالحاً.',
    'date_equals' => 'يجب أن يكون :attribute تاريخاً مساوياً لـ :date.',
    'date_format' => 'ليس :attribute مطابقاً للشكل :format.',
    'declined' => 'يجب أن يرفض :attribute.',
    'declined_if' => 'يجب أن يرفض :attribute عندما يكون :other هو :value.',
    'different' => 'يجب أن يكون :attribute و :other مختلفين.',
    'digits' => 'يجب أن يكون :attribute عدداً من :digits أرقام.',
    'digits_between' => 'يجب أن يكون :attribute عدداً بين :min و :max أرقام.',
    'dimensions' => 'ليس :attribute أبعاداً صالحة للصورة.',
    'distinct' => 'حقل :attribute يحتوي على قيمة مكررة.',
    'email' => 'يجب أن يكون :attribute عنوان بريد إلكتروني صالح.',
    'ends_with' => 'يجب أن ينتهي :attribute بأحد الأشكال التالية: :values.',
    'enum' => 'القيمة المختارة ل :attribute غير صالحة.',
    'exists' => 'القيمة المختارة ل :attribute غير صالحة.',
    'file' => 'يجب أن يكون :attribute ملفاً.',
    'filled' => 'يجب أن يكون حقل :attribute مملوءاً.',
    'gt' => [
        'numeric' => 'يجب أن يكون :attribute أكبر من :value.',
        'file' => 'يجب أن يكون :attribute أكبر من :value كيلوبايت.',
        'string' => 'يجب أن يكون :attribute أكبر من :value حرفاً.',
        'array' => 'يجب أن يحتوي :attribute على أكثر من :value عناصر.',
    ],
    'gte' => [
        'numeric' => 'يجب أن يكون :attribute أكبر من أو يساوي :value.',
        'file' => 'يجب أن يكون :attribute أكبر من أو يساوي :value كيلوبايت.',
        'string' => 'يجب أن يكون :attribute أكبر من أو يساوي :value حرفاً.',
        'array' => 'يجب أن يحتوي :attribute على عدد :value عناصر أو أكثر.',
    ],
    'image' => 'يجب أن يكون :attribute صورة.',
    'in' => 'القيمة المختارة ل :attribute غير صالحة.',
    'in_array' => 'حقل :attribute غير موجود في :other.',
    'integer' => 'يجب أن يكون :attribute عدداً صحيحاً.',
    'ip' => 'يجب أن يكون :attribute عنوان IP صالحاً.',
    'ipv4' => 'يجب أن يكون :attribute عنوان IPv4 صالحاً.',
    'ipv6' => 'يجب أن يكون :attribute عنوان IPv6 صالحاً.',
    'json' => 'يجب أن يكون :attribute نصاً من نوع JSON.',
    'lt' => [
        'numeric' => 'يجب أن يكون :attribute أصغر من :value.',
        'file' => 'يجب أن يكون :attribute أصغر من :value كيلوبايت.',
        'string' => 'يجب أن يكون :attribute أصغر من :value حرفاً.',
        'array' => 'يجب أن يحتوي :attribute على أقل من :value عناصر.',
    ],
    'lte' => [
        'numeric' => 'يجب أن يكون :attribute أصغر من أو يساوي :value.',
        'file' => 'يجب أن يكون :attribute أصغر من أو يساوي :value كيلوبايت.',
        'string' => 'يجب أن يكون :attribute أصغر من أو يساوي :value حرفاً.',
        'array' => 'يجب أن يحتوي :attribute على عدد :value عناصر أو أقل.',
    ],
    'mac_address' => 'يجب أن يكون :attribute عنوان MAC صالحاً.',
    'max' => [
        'numeric' => 'يجب أن تكون قيمة :attribute أصغر من :max.',
        'file' => 'يجب أن يكون حجم ملف :attribute أصغر من :max كيلوبايت.',
        'string' => 'يجب أن لا يتجاوز طول نص :attribute عن :max حروف.',
        'array' => 'يجب أن لا يحتوي :attribute على أكثر من :max عناصر.',
    ],
    'mimes' => 'يجب أن يكون ملفًا من نوع :attribute واحدًا من الأنواع: :values.',
    'mimetypes' => 'يجب أن يكون ملفًا من نوع :attribute واحدًا من الأنواع: :values.',
    'min' => [
        'numeric' => 'يجب أن تكون قيمة :attribute أكبر من :min.',
        'file' => 'يجب أن يكون حجم ملف :attribute أكبر من :min كيلوبايت.',
        'string' => 'يجب أن تكون طول نص :attribute أكبر من :min حروف.',
        'array' => 'يجب أن يحتوي :attribute على الأقل عناصر :min.',
    ],
    'not_in' => 'عنصر المحدد :attribute غير صالح.',
    'not_regex' => 'تنسيق :attribute غير صالح.',
    'numeric' => 'يجب أن يكون :attribute رقماً.',
    'password' => 'كلمة المرور غير صحيحة.',
    'present' => 'يجب أن يكون الحقل :attribute موجوداً.',
    'regex' => 'تنسيق :attribute غير صحيح.',
    'required' => 'حقل :attribute مطلوب.',
    'required_if' => 'حقل :attribute مطلوب في حال كان :other يساوي :value.',
    'required_unless' => 'حقل :attribute مطلوب إلا إذا كان :other يساوي :values.',
    'required_with' => 'حقل :attribute مطلوب إذا توفر :values.',
    'required_with_all' => 'حقل :attribute مطلوب إذا توفر :values.',
    'required_without' => 'حقل :attribute مطلوب إذا لم يتوفر :values.',
    'required_without_all' => 'حقل :attribute مطلوب إذا لم يتوفر أي من :values.',
    'same' => 'يجب أن يتطابق :attribute و :other.',
    'size' => [
        'numeric' => 'يجب أن تكون قيمة :attribute أكبر من :size.',
        'file' => 'يجب أن يكون حجم ملف :attribute أكبر من :size كيلوبايت.',
        'string' => 'يجب أن تكون طول نص :attribute أكبر من :size حروف.',
        'array' => 'يجب أن يحتوي :attribute على :size عناصر بالضبط.',
    ],
    'starts_with' => 'يجب أن يبدأ :attribute بأحد القيم التالية: :values',
    'string' => 'يجب أن يكون :attribute نصًا.',
    'timezone' => 'يجب أن تكون :attribute تواريخًا صالحة.',
    'unique' => 'قيمة :attribute مُستخدمة من قبل.',
    'uploaded' => 'فشل في تحميل الملف :attribute.',
    'url' => 'تنسيق رابط :attribute غير صحيح.',
    'uuid' => 'يجب أن يكون :attribute مُماثلاً لتنسيق UUID.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [
            'avatar' => 'Avatar',
            'email' => 'عنوان البريد الإلكتروني',
            'name' => 'إسم المستخدم',
            'password' => 'كلمة المرور',
            'password_confirmation' => 'تأكيد كلمة المرور',
            'phone' => 'رقم الهاتف',
            'message' => 'الرسالة',
            'new_password' => 'كلمة المرور الجديدة',
            'new_password_confirmation' => 'تأكيد كلمة المرور الجديدة',
            'old_password' => 'كلمة المرور القديمة',
            'timezone' => 'التوقيت',
            'image' => 'الصورة',
            'gender'=>'الجنس',
            ''=>'',
            ''=>'',
            ''=>'',
            ''=>'',
            ''=>'',
            ''=>'',
            ''=>'',
            ''=>'',
            ''=>'',
            ''=>'',
            ''=>'',
            ''=>'',
            ''=>'',
            ''=>'',
            ''=>'',
    ],
];
