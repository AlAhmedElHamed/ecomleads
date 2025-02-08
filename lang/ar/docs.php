<?php

return [
    'navigation' => [
        'documentation' => 'الوثائق',
        'getting_started' => 'البداية',
        'managing_leads' => 'إدارة العملاء المحتملين',
        'campaigns' => 'الحملات',
        'analytics' => 'التحليلات',
        'team_management' => 'إدارة الفريق',
        'settings' => 'الإعدادات',
        'api' => 'واجهة برمجة التطبيقات',
        'creative_studio' => 'استوديو الإبداع',
        'social_media' => 'وسائل التواصل الاجتماعي',
        'previous' => 'السابق',
        'next' => 'التالي',
    ],

    'getting_started' => [
        'title' => 'البداية',
        'introduction' => 'مقدمة',
        'features' => 'المميزات',
        'requirements' => 'المتطلبات',
        'quick_start' => 'البدء السريع',

        'introduction_text' => 'مرحباً بك في نظام إدارة العملاء المحتملين! هذا النظام يساعدك في تتبع وإدارة العملاء المحتملين وحملاتك التسويقية بكفاءة. سنقوم بتوجيهك خلال الخطوات الأولى لبدء استخدام النظام.',

        'features_list' => [
            'إدارة العملاء المحتملين بسهولة وفعالية',
            'إنشاء وإدارة الحملات التسويقية',
            'تحليلات متقدمة وتقارير مفصلة',
            'إدارة الفريق والصلاحيات',
            'تكامل مع منصات التواصل الاجتماعي',
            'استوديو إبداعي متكامل',
            'تصدير وتحليل البيانات',
            'واجهة مستخدم سهلة الاستخدام',
            'دعم متعدد اللغات',
        ],

        'requirements_list' => [
            'PHP 8.2 أو أحدث',
            'قاعدة بيانات MySQL',
            'متصفح حديث',
            'اتصال بالإنترنت',
            'حساب في منصات التواصل الاجتماعي (للتكامل)',
            'مساحة تخزين كافية للوسائط',
        ],

        'quick_start_steps' => [
            [
                'title' => 'تسجيل الدخول',
                'description' => 'قم بتسجيل الدخول باستخدام بيانات اعتماد حسابك. إذا لم يكن لديك حساب، يمكنك إنشاء حساب جديد.',
            ],
            [
                'title' => 'إعداد الملف الشخصي',
                'description' => 'قم بتحديث معلومات ملفك الشخصي وإعدادات الحساب.',
            ],
            [
                'title' => 'إضافة أعضاء الفريق',
                'description' => 'قم بدعوة أعضاء فريقك وتعيين أدوارهم وصلاحياتهم.',
                'code' => 'php artisan invite:team member@example.com --role=manager',
            ],
            [
                'title' => 'إنشاء حملة',
                'description' => 'قم بإنشاء حملتك الأولى وتحديد الميزانية والأهداف.',
            ],
            [
                'title' => 'تتبع النتائج',
                'description' => 'استخدم لوحة التحكم لمراقبة أداء حملاتك وتتبع العملاء المحتملين.',
            ],
        ],
    ],

    'managing_leads' => [
        'title' => 'إدارة العملاء المحتملين',
        'overview' => 'نظرة عامة',
        'adding_leads' => 'إضافة عملاء محتملين',
        'importing_leads' => 'استيراد العملاء المحتملين',
        'lead_scoring' => 'تقييم العملاء المحتملين',
        'lead_nurturing' => 'رعاية العملاء المحتملين',
        'automation' => 'الأتمتة',
    ],

    'campaigns' => [
        'title' => 'الحملات',
        'creating_campaigns' => 'إنشاء الحملات',
        'campaign_settings' => 'إعدادات الحملة',
        'tracking_performance' => 'تتبع الأداء',
        'optimization' => 'التحسين',
        'budget_management' => 'إدارة الميزانية',
    ],

    'analytics' => [
        'title' => 'التحليلات',
        'overview' => 'نظرة عامة',
        'key_metrics' => 'المقاييس الرئيسية',
        'custom_reports' => 'التقارير المخصصة',
        'data_export' => 'تصدير البيانات',
        'insights' => 'الرؤى والتوصيات',
    ],

    'team_management' => [
        'title' => 'إدارة الفريق',
        'roles' => 'الأدوار والصلاحيات',
        'inviting_members' => 'دعوة الأعضاء',
        'managing_permissions' => 'إدارة الصلاحيات',
        'activity_logs' => 'سجلات النشاط',
    ],

    'settings' => [
        'title' => 'الإعدادات',
        'profile' => 'الملف الشخصي',
        'notifications' => 'الإشعارات',
        'integrations' => 'التكاملات',
        'api_keys' => 'مفاتيح API',
        'billing' => 'الفواتير',
    ],

    'api' => [
        'title' => 'واجهة برمجة التطبيقات',
        'authentication' => 'المصادقة',
        'endpoints' => 'نقاط النهاية',
        'rate_limits' => 'حدود الطلبات',
        'examples' => 'أمثلة',
        'errors' => 'الأخطاء',
    ],

    'social_media' => [
        'title' => 'وسائل التواصل الاجتماعي',
        'overview' => 'نظرة عامة',
        'platforms' => [
            'facebook' => [
                'title' => 'فيسبوك',
                'setup' => 'إعداد التكامل',
                'features' => 'المميزات',
                'requirements' => 'المتطلبات',
            ],
            'instagram' => [
                'title' => 'انستغرام',
                'setup' => 'إعداد التكامل',
                'features' => 'المميزات',
                'requirements' => 'المتطلبات',
            ],
            'twitter' => [
                'title' => 'تويتر (إكس)',
                'setup' => 'إعداد التكامل',
                'features' => 'المميزات',
                'requirements' => 'المتطلبات',
            ],
            'tiktok' => [
                'title' => 'تيك توك',
                'setup' => 'إعداد التكامل',
                'features' => 'المميزات',
                'requirements' => 'المتطلبات',
            ],
            'linkedin' => [
                'title' => 'لينكد إن',
                'setup' => 'إعداد التكامل',
                'features' => 'المميزات',
                'requirements' => 'المتطلبات',
            ],
        ],
        'features' => [
            'automation' => 'الأتمتة',
            'scheduling' => 'الجدولة',
            'analytics' => 'التحليلات',
            'engagement' => 'التفاعل',
            'lead_generation' => 'توليد العملاء المحتملين',
        ],
    ],

    'creative_studio' => [
        'title' => 'استوديو الإبداع',
        'overview' => 'نظرة عامة',
        'getting_started' => 'البداية',
        'features' => [
            'image_editor' => 'محرر الصور',
            'video_editor' => 'محرر الفيديو',
            'templates' => 'القوالب',
            'assets' => 'الأصول',
            'media_library' => 'مكتبة الوسائط',
        ],
        'tools' => [
            'crop' => 'القص',
            'resize' => 'تغيير الحجم',
            'filters' => 'المرشحات',
            'text' => 'النص',
            'shapes' => 'الأشكال',
            'layers' => 'الطبقات',
        ],
        'tutorials' => [
            'basic_editing' => 'التحرير الأساسي',
            'advanced_features' => 'الميزات المتقدمة',
            'templates' => 'استخدام القوالب',
            'best_practices' => 'أفضل الممارسات',
        ],
    ],

    'common' => [
        'note' => 'ملاحظة',
        'warning' => 'تحذير',
        'tip' => 'نصيحة',
        'example' => 'مثال',
        'see_also' => 'انظر أيضاً',
        'related' => 'مواضيع ذات صلة',
        'updated' => 'تم التحديث',
    ],
];
