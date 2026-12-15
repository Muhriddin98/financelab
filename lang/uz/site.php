<?php

// Statik matnlarning oʻzbekcha varianti. Tuzilma config/site.php bilan bir xil
// bo'lishi shart (SiteContent array_replace_recursive bilan merge qiladi).
// Slug, image, href, anchor, email, sana va DB seed datalari (projects,
// insights) BU YERDA EMAS — ular o'z holicha qoladi.
return [
    'site' => [
        'description' => 'FinanceLab — Moliyaviy va investitsiya konsaltingi',
        'tagline' => 'Moliyaviy tafakkur. Amaliyotda.',
        'nav' => [
            ['label' => 'Konsalting'],
            ['label' => 'Akademiya'],
            ['label' => 'Media'],
            ['label' => 'Tadqiqotlar'],
            ['label' => 'Biz haqimizda'],
        ],
        'metrics' => [
            ['label' => 'Koʻrib chiqilgan loyihalar'],
            ['label' => 'Yillik professional tajriba'],
            ['value' => 'Turli', 'label' => 'Iqtisodiyot tarmoqlari'],
            ['value' => 'Amaliy', 'label' => 'Ekspertiza va tahlil'],
        ],
        'hero' => [
            'eyebrow' => 'MOLIYAVIY TAFAKKUR.',
            'lines' => ['Moliyaviy', 'tafakkur.', 'Amaliyotda.'],
            'description' => 'Modellashtiramiz, tahlil qilamiz, o‘rgatamiz va tushuntiramiz.',
            'note' => 'Moliyaviy tajribani asoslangan qarorlar, bilim va yangi imkoniyatlarga aylantiramiz.',
        ],
        'founder' => [
            'name' => 'Laziz Sherovatov',
            'role' => 'Moliyaviy modellashtirish va investitsiya tahlili bo‘yicha mutaxassis',
            'bio' => [
                'Laziz Sherovatov sakkiz yildan ortiq vaqt davomida loyihalarni moliyaviy-iqtisodiy baholash, TIA tayyorlash va ekspertizadan o‘tkazish hamda investitsiya tahlili bilan shug‘ullanib keladi.',
                'U konchilik, metallurgiya, avtomobilsozlik va sanoat ishlab chiqarishidagi loyihalarda ishlagan. Shu tajribaga tayangan holda konsalting, amaliy ta’lim va tahlilni birlashtirgan FinanceLab’ga asos soldi.',
            ],
        ],
        'footer' => ['copyright' => '© 2026 FinanceLab. Barcha huquqlar himoyalangan.'],
    ],

    'about_page' => [
        'who' => [
            'label' => 'Biz kimmiz',
            'title' => 'FinanceLab bir nazarda',
            'text' => 'FinanceLab moliyaviy ekspertiza, sohaviy bilim va ma’lumotlarga asoslangan tahliliy salohiyatni birlashtiradi. Biz mijozlarga investitsiya imkoniyatlarini baholash, moliyaviy natijalarni tahlil qilish va murakkab biznes hamda investitsiya vazifalari uchun amaliy yechimlar ishlab chiqishda yordam beramiz.',
        ],
        'expertise' => [
            'label' => 'Bizning ekspertizamiz',
            'title' => 'Murakkab biznes qarorlari uchun integratsiyalashgan ekspertiza.',
            'text' => 'Samarali investitsiya va biznes konsaltingi moliyaviy hisob-kitoblardan ko‘proq narsani talab qiladi. U soha dinamikasi, operatsion voqelik va moliyaviy natijalar ortidagi iqtisodiy omillarni tushunishni nazarda tutadi. Ishimiz uchta bir-birini to‘ldiruvchi yo‘nalishni birlashtiradi:',
            'cards' => [
                ['title' => 'Moliyaviy va investitsiya konsaltingi', 'text' => 'Moliyaviy modellashtirish, TIA, investitsiya tahlili va biznes diagnostikasi.'],
                ['title' => 'Sohaviy ekspertiza', 'text' => 'Avtomobilsozlik, konchilik va metallurgiya hamda sanoat ishlab chiqarishi bo‘yicha maxsus bilimlar.'],
                ['title' => 'Ma’lumotlar intellekti va raqamli yechimlar', 'text' => 'Ma’lumotlar tahlili, vizualizatsiya va murakkab axborotni foydali biznes xulosalariga aylantiruvchi raqamli vositalar.'],
            ],
        ],
        'founder' => [
            'highlights' => [
                ['title' => '8+ yil', 'text' => 'professional tajriba'],
                ['title' => '50+ loyiha', 'text' => 'kapital talab tarmoqlarda ko‘rib chiqilgan'],
                ['title' => 'Asosiy tarmoqlar', 'text' => 'Konchilik va metallurgiya, avtomobilsozlik, ishlab chiqarish va boshqa sanoat tarmoqlari.'],
            ],
        ],
        'team' => [
            'label' => 'Bizning jamoa va assotsiatsiyalangan maslahatchilar',
            'title' => 'Tajribali mutaxassislar. Bir-birini to‘ldiruvchi ekspertiza.',
            'text' => 'FinanceLab moliyaviy konsalting ekspertizasi va maxsus soha hamda texnik bilimlarga ega mustaqil katta mutaxassislar tarmog‘ini birlashtiradi. Bunday moslashuvchan hamkorlik modeli har bir topshiriqning aniq ehtiyojlariga mos ko‘p tarmoqli jamoalarni shakllantirish imkonini beradi.',
            'note' => 'Assotsiatsiyalangan maslahatchilar FinanceLab bilan loyiha asosida hamkorlik qiladi va o‘zlarining mustaqil professional maqomini saqlab qoladi.',
        ],
        'emerging' => [
            'label' => 'Yosh iste’dodlar',
            'title' => 'Tahlilchi mutaxassislarning yangi avlodini tarbiyalaymiz.',
            'text' => 'Biz kuchli tahliliy ko‘nikmalar akademik bilim, amaliy tajriba va professional rahbarlik uyg‘unligida shakllanadi deb hisoblaymiz. FinanceLab yosh mutaxassislarga tajribali professionallar nazoratida real tadqiqotlar, moliyaviy tahlil va konsalting topshiriqlarida ishtirok etish imkoniyatlarini taqdim etishga intiladi.',
        ],
        'how' => [
            'label' => 'Qanday ishlaymiz',
            'title' => 'Har bir loyiha uchun to‘g‘ri ekspertiza.',
            'text' => 'Har bir topshiriq moliyaviy, sohaviy va tahliliy muammolarning turli uyg‘unligini taqdim etadi. FinanceLab qat’iy jamoa tuzilmasiga tayanmasdan, aniq loyihaga moslashgan moslashuvchan yondashuvni qo‘llaydi.',
            'steps' => [
                ['title' => 'Vazifani tushunish', 'text' => 'Mijozning maqsadlari, qaror konteksti va asosiy tahliliy talablarini aniqlaymiz.'],
                ['title' => 'Kerakli ekspertizani jalb qilish', 'text' => 'Topshiriq uchun zarur moliyaviy, sohaviy va texnik salohiyatni belgilaymiz.'],
                ['title' => 'Puxta tahlil qilish', 'text' => 'Tizimli metodologiyalar, shaffof farazlar va dalillarga asoslangan tahlilni qo‘llaymiz.'],
                ['title' => 'Amaliy xulosalarni yetkazish', 'text' => 'Amaliy biznes va investitsiya qarorlarini qo‘llab-quvvatlovchi xulosalar va tavsiyalarga e’tibor qaratamiz.'],
            ],
        ],
    ],

    'pillars' => [
        ['name' => 'Konsalting', 'verb' => 'BIZ YECHIM TOPAMIZ.', 'description' => 'Asosli qarorlar va barqaror rivojlanish uchun moliyaviy modellar, TIA va tahlil.'],
        ['name' => 'Akademiya', 'verb' => 'BIZ O‘RGATAMIZ.', 'description' => 'Moliya mutaxassislari uchun real loyihalar asosidagi amaliy ta’lim.'],
        ['name' => 'Media', 'verb' => 'BIZ TUSHUNTIRAMIZ.', 'description' => 'Moliya, investitsiyalar va tarmoqlar iqtisodiyoti bo‘yicha tushunarli maqolalar, tahlil va dalillarga tayangan tadqiqotlar.'],
    ],

    'services' => [
        'Moliyaviy modellashtirish va investitsiya tahlili',
        'Texnik-iqtisodiy asoslash (TIA)',
        'Mustaqil moliyaviy-iqtisodiy ekspertiza',
        'Biznes diagnostikasi va moliyaviy tahlil',
        'Ma’lumotlar tahlili va vizualizatsiya',
        'Korporativ veb-saytlarni yaratish va texnik qo‘llab-quvvatlash',
    ],

    'service_descriptions' => [
        'Loyiha iqtisodiyoti, investitsiya samaradorligi, moliyalashtirish ehtiyoji va moliyaviy xatarlarni baholash uchun moliyaviy modellar tuzamiz.',
        'Texnik, tijorat va investitsiya parametrlarini hisobga olib, loyiha iqtisodiy jihatdan asoslimi yoki yo‘qmi, shuni baholaymiz.',
        'TIA, moliyaviy modellar va asosiy taxminlarni mustaqil tekshirib, kamchiliklar, nomuvofiqliklar va jiddiy moliyaviy xatarlarni aniqlaymiz.',
        'Biznes natijalari, moliyaviy holat, xarajatlar tarkibi va pul oqimini tahlil qilib, rentabellik nimaga bog‘liqligini va uni qanday yaxshilash mumkinligini ko‘rsatamiz.',
        'Python, SQL va Power BI yordamida ma’lumotlarni tartibga keltiramiz, tahlil qilamiz va natijalarni interaktiv hisobotlarda ko‘rsatamiz.',
        'Kompaniya va xizmatlari haqida ma’lumot topish hamda bog‘lanish qulay bo‘lgan korporativ saytlarni loyihalaymiz, ishlab chiqamiz va qo‘llab-quvvatlaymiz.',
    ],

    'service_groups' => [
        ['title' => 'Moliyaviy va investitsiya konsaltingi', 'description' => 'Investitsiyalarni baholash va biznes bo‘yicha asosli qarorlar qabul qilishda yordam beramiz.'],
        ['title' => 'Ma’lumotlar tahlili va raqamli yechimlar', 'description' => 'Ma’lumotlarni tahlil qilamiz va biznes vazifalariga mos raqamli yechimlar yaratamiz.'],
    ],

    'service_bodies' => [
        [
            'Biz operatsion farazlarni moliyaviy natijalar bilan bog‘lovchi kompleks moliyaviy modellarni quramiz: daromad omillari, xarajatlar, kapital qo‘yilmalar, aylanma mablag‘, qarz va o‘z kapitali. Har bir muhim faraz hujjatlashtirilgan va kuzatiladigan — qaror qabul qiluvchilar natijani nima shakllantirishini aniq ko‘radi.',
            'Modellar bezak uchun emas, qarorlar uchun quriladi. Ssenariy va sezuvchanlik tahlili hajmlar, narxlar, xarajatlar yoki muddatlar o‘zgarganda qaytim qanday o‘zgarishini ko‘rsatadi — homiylar, kreditorlar va investorlarga mablag‘ kiritishdan oldin realistik baza ssenariyda kelishishga yordam beradi.',
        ],
        [
            'TIA bozor imkoniyatini texnik haqiqat va moliyaviy imkoniyat bilan bog‘laydi. Talab, narxlar, ishlab chiqarish yoki xizmat hajmlari, investitsion ehtiyojlar va operatsion xarajatlarni yagona izchil tuzilmada baholaymiz.',
            'Natija — investitsion darajadagi hujjat: hayotiylik, moliyalashtirish ehtiyojlari, qoplanish va risk omillari bo‘yicha aniq xulosalar — aksiyadorlar, banklar va rivojlanish institutlari uchun mos.',
        ],
        [
            'Mustaqil ekspertiza model, TIA yoki investitsion taklifning yaxlitligini tekshiradi. Farazlar mantiqi, hisob-kitoblar izchilligi va prognozlar realligini bozor va loyiha maʼlumotlariga solishtirib tekshiramiz.',
            'Tizimli xulosa olasiz: nima ishonchli, nima mo‘rt va qarorgacha nimani o‘zgartirish kerak — qarordan keyin emas.',
        ],
        [
            'Diagnostika sizda bor raqamlardan boshlanadi: moliyaviy hisobotlar, boshqaruv hisobotlari va operatsion maʼlumotlar. Rentabellik, xarajatlar tuzilmasi, pul aylanishi va moliyaviy holatni o‘rganib, qiymat qayerda yaratilishi — va qayerda sizib chiqishini topamiz.',
            'Xulosalar ustuvorliklarga aylanadi: qaysi omillarni boshqarish, qaysi xarajatlarni hal qilish va pul oqimi hamda qaytimni birinchi navbatda nima yaxshilashi.',
        ],
        [
            'Xom biznes maʼlumotlari faqat tuzilmalangan va ko‘rinarli bo‘lganda foydali bo‘ladi. Jadvallar, hisob tizimlari va boshqa manbalardan maʼlumotlarni yig‘ib, tozalab, modellashtirib, interaktiv doshboard va hisobotlar quramiz.',
            'Python, SQL va Power BI yordamida takrorlanuvchi qo‘lda hisobotlarni natijalarning jonli ko‘rinishiga aylantiramiz — rahbarlar muammolarni erta ko‘radi va taxmin bilan emas, dalillar bilan harakat qiladi.',
        ],
        [
            'Korporativ sayt ko‘pincha hamkor, mijoz yoki kreditorning birinchi due diligence qadami bo‘ladi. Biznes nima bilan shug‘ullanishi va nima uchun ishonchli ekanini tushuntiruvchi tez, tushunarli va professional saytlarni loyihalab yaratamiz.',
            'Ishga tushgach saytni qo‘llab-quvvatlaymiz: kontent yangilash, texnik holat va kichik yaxshilashlar — raqamli ishtirok jamoangizga yuk bo‘lmasdan dolzarb qoladi.',
        ],
    ],

    'industries' => [
        ['name' => 'Konchilik va metallurgiya'],
        ['name' => 'Avtomobilsozlik'],
        ['name' => 'Sanoat ishlab chiqarishi'],
        ['name' => 'Energetika'],
        ['name' => 'Infratuzilma'],
    ],

    'industry_descriptions' => [
        'Loyiha iqtisodiyoti, ishlab chiqarish farazlari va kapital rejalash.',
        'Mahalliylashtirish, yigʻish iqtisodiyoti va ishlab chiqarishni koʻpaytirish.',
        'Quvvat, birlik iqtisodiyoti va aylanma mablagʻ ehtiyoji.',
        'Kapital ehtiyoji, operatsion ssenariylar va uzoq muddatli qaytim.',
        'Uzoq yashovchi aktivlar, talab ssenariylari va moliyalashtirish tuzilmalari.',
    ],

    'copy' => [
        'pillars' => ['label' => 'BITTA BREND. UCH YO‘NALISH.', 'title' => 'Yechim topamiz. O‘rgatamiz. Tushuntiramiz.', 'description' => 'FinanceLab amaliy yechimlar yaratish, bilimlarni rivojlantirish va yangi imkoniyatlar ochish uchun tahliliy fikrlash, real tajriba hamda zamonaviy vositalarni birlashtiradi.'],
        'expertise' => ['label' => 'BIZNING EKSPERTIZAMIZ', 'title' => "Murakkab ma’lumotlardan asosli qarorlargacha.", 'description' => 'Loyihaning barcha bosqichlarida moliyaviy va tahliliy ko‘mak beramiz: — g‘oya va konsepsiyadan loyihani moliyaviy-iqtisodiy asoslash hamda amalga oshirishdagi tahliliy ko‘makkacha.'],
        'industries' => ['label' => 'TARMOQLAR', 'title' => "Yirik tarmoqlardagi tajriba.", 'description' => 'Iqtisodiyotning asosiy tarmoqlaridagi loyihalar bilan ishlaymiz. Hisob-kitob va xulosalarda har bir tarmoqning o‘ziga xos jihatlarini hisobga olamiz.'],
        'work' => ['label' => 'TANLANGAN LOYIHALAR', 'title' => 'Amaliy tajribaga asoslangan professional salohiyat.'],
        'insights' => ['label' => 'SO‘NGGI MAQOLALAR VA TADQIQOTLAR', 'title' => 'Tahlil. G‘oyalar. Istiqbollar.'],
        'cta' => ['label' => 'ASOSLANGAN QARORLAR SARI BIRGALIKDA', 'title' => "Loyihani baholash yoki biror mavzuni chuqur o‘rganish kerakmi?"],
        'actions' => [
            'explore' => 'FinanceLab bilan tanishing', 'discuss' => 'Loyihani muhokama qilish',
            'services' => 'Barcha xizmatlar', 'projects' => 'Barcha loyihalar',
            'insights' => 'Barcha tadqiqotlar va tahlillar', 'experience' => 'Tajribamiz bilan tanishing',
            'learn' => 'Batafsil',
        ],
    ],

    'pages' => [
        'advisory' => [
            'label' => 'FinanceLab Advisory', 'title' => 'Asosli qarorlar uchun puxta tahlil.',
            'intro' => 'Investitsiya va boshqaruv qarorlari uchun moliyaviy modellar, TIA, mustaqil loyiha ekspertizasi va biznes tahlili.',
            'body' => [
                'Investitsiya qarori tahlil qanchalik puxta bo‘lsa, shunchalik asosli bo‘ladi. Loyihaning tijorat, texnik va moliyaviy parametrlarini birgalikda ko‘rib, natijaga ta’sirini ko‘rsatamiz.',
                'Dastlabki baholashdan bank ko‘rib chiqishi uchun TIA tayyorlashgacha tashabbuskorlarga variantlarni solishtirish, xatarlarni baholash va investor hamda kreditorlar bilan muzokaraga tayyorlanishda yordam beramiz.',
            ],
        ],
        'academy' => [
            'label' => 'FinanceLab Academy', 'title' => 'Amaliy bilim. Real vazifalar.',
            'intro' => 'Mutaxassislarga olgan bilimini ishda qo‘llashni o‘rgatuvchi, real loyihalarga asoslangan moliyaviy ta’lim.',
            'seo_title' => 'FinanceLab Academy — Amaliy moliyaviy ta’lim',
            'seo_description' => 'Real loyiha tajribasiga asoslangan moliyaviy modellashtirish, investitsiya tahlili va investitsiya loyihalarini baholash bo‘yicha amaliy ta’lim.',
            'body' => [
                'Amaliy vazifalar orqali moliyaviy model tuzish, investitsiyalarni tahlil qilish va loyihaning iqtisodiy jihatdan asoslanganini tekshirishni o‘rgatamiz.',
                'Asosiy e’tibor jadvalning o‘ziga emas, hisob-kitob mantiqiga qaratiladi: taxminlarni asoslash, biznes natijasiga ta’sir qiluvchi omillarni ajratish va xulosalarni aniq tushuntirish.',
                'Dasturlar va qabul sanalari shu sahifada e’lon qilinadi. Hozircha tadqiqotlarimiz bilan tanishishingiz yoki jamoangiz uchun qanday ta’lim kerakligini biz bilan muhokama qilishingiz mumkin.',
            ],
        ],
        'media' => [
            'label' => 'FinanceLab Media', 'title' => 'Murakkab mavzularni sodda tilda tushuntiramiz.',
            'intro' => 'Moliyaviy modellar, investitsiya tahlili va TIAni tushuntiramiz. Biznes va investitsiya qarorlari qanday iqtisodiy hisob-kitoblarga tayanishini ko‘rsatamiz.',
            'body' => [
                'Moliyaviy model qanday ishlashi, loyihalar qanday baholanishi va iqtisodiy taxminlar qarorlarga qanday ta’sir qilishini misollar bilan tushuntiramiz.',
                'Maqolalar, tahliliy misollar va grafiklarda moliya nazariyasining amalda qanday ishlashini ko‘rsatamiz.',
            ],
        ],
        'about' => [
            'label' => 'FinanceLab haqida', 'title' => 'Tajribamizni ishga solamiz va boshqalar bilan bo‘lishamiz.',
            'intro' => 'FinanceLab real loyiha tajribasiga tayangan holda moliyaviy va investitsiya konsaltingi, amaliy ta’lim hamda dalillarga asoslangan tahlilni birlashtiradi.',
        ],
        'projects' => [
            'label' => 'TANLANGAN LOYIHALAR', 'title' => 'Amaliy tajribaga asoslangan professional salohiyat.',
            'intro' => 'Kapital sig‘imi yuqori tarmoqlardagi loyiha vazifalaridan misollar. Zarur hollarda mijoz nomi oshkor qilinmaydi.',
        ],
        'insights' => [
            'label' => 'FinanceLab tahlili', 'title' => 'Tahlil. G‘oyalar. Istiqbollar.',
            'intro' => 'Tarmoqlar, investitsiya loyihalari va iqtisodiy o‘zgarishlarni dalillar asosida o‘rganamiz. Investitsiya qaroriga qaysi omillar va xatarlar ta’sir qilishini hamda uning ehtimoliy oqibatlarini tahlil qilamiz.',
        ],
        'contact' => [
            'label' => 'FINANCELAB BILAN BOG‘LANISH', 'title' => 'Asoslangan qarorlar sari birgalikda.',
            'intro' => 'Loyihani baholash, jamoangizni o‘qitish yoki tadqiqot mavzusini taklif qilishni istaysizmi? Vazifani qisqacha yozing.',
        ],
        'privacy' => [
            'label' => 'Maxfiylik siyosati', 'title' => 'Maxfiylik siyosati',
            'intro' => 'FinanceLab shaxsiy ma’lumotlaringiz va yuborgan hujjatlaringizni qanday yig‘ishi, ishlatishi va himoya qilishi haqida.',
        ],
        'terms' => [
            'label' => 'Foydalanish shartlari', 'title' => 'FinanceLab saytidan foydalanish shartlari',
            'intro' => 'Sayt materiallaridan foydalanish qoidalari.',
        ],
    ],

    'contact_copy' => [
        'heading' => 'Murojaatda nimalarni yozish kerak?',
        'paragraphs' => [
            'Nimani baholayotganingizni, ish qaysi bosqichda ekanini va qanday qaror qabul qilishingiz kerakligini yozing.',
            'Bizga bevosita yozing yoki loyiha tavsifini forma orqali yuboring. Tayyorlagan tavsifingizni yuklab olishingiz ham mumkin.',
        ],
        'labels' => [
            'name' => 'Ismingiz', 'email' => 'Elektron pochta manzilingiz',
            'organization' => 'Tashkilot (ixtiyoriy)', 'interest' => 'Murojaat yo‘nalishi',
            'message' => 'Loyiha yoki savolingiz haqida qisqacha',
            'file' => 'Fayl biriktirish (ixtiyoriy)',
        ],
        'placeholders' => [
            'message' => 'Loyihangiz, biznes vazifangiz yoki qanday yordam kerakligini qisqacha yozing.',
        ],
        'button' => 'Xabar yuborish',
        'note' => '',
        'success' => 'Rahmat! Xabaringiz yuborildi. Tez orada bogʻlanamiz.',
        'options' => ['Moliyaviy va investitsiya konsaltingi', 'Ma’lumotlar tahlili va raqamli yechimlar', 'Akademiya va korporativ ta’lim', 'Media va tadqiqotlar', 'Umumiy savollar'],
        'privacy' => 'Forma orqali yuborgan ma’lumotlaringiz maxfiy ko‘rib chiqiladi va faqat murojaatingizga javob berish uchun ishlatiladi.',
        'privacy_note' => 'Formani yuborish orqali Maxfiylik siyosati bilan tanishganingizni tasdiqlaysiz.',
    ],

    'service_details' => [
        'financial-modeling' => [
            'title' => 'Moliyaviy modellashtirish va investitsiya tahlili',
            'lead' => 'Moliyaviy modellar tuzib, asosiy taxminlar investitsiya qaroriga qanday ta’sir qilishini tahlil qilamiz.',
            'overview_title' => 'Asosiy taxminlardan investitsiya qarorigacha.',
            'overview' => [
                'Puxta moliyaviy model kelajakni prognoz qilish bilan birga, biznes yoki loyiha qanday qiymat yaratishini tushunishga yordam beradi.',
                'Tijorat, operatsion va moliyaviy parametrlarni bitta modelda bog‘laymiz. Har bir variant bo‘yicha loyiha iqtisodiyoti, investitsiya samaradorligi, moliyalashtirishga ehtiyoj va xatarlarni ko‘rsatamiz.',
                'Yondashuvimiz boshlang‘ich ma’lumotlar shaffofligi, hisob-kitoblar izchilligi va muqobil ssenariylarni amaliy tahlil qilishga asoslanadi.',
            ],
            'short' => [
                'Kompleks moliyaviy modellashtirish.',
                'Investitsiya hayotiyligi va daromadliligini baholash.',
                'Moliyalashtirish va qarz yukini tahlil qilish (CFADS, DSCR).',
                'Ssenariy va sezgirlik tahlili.',
            ],
            'what' => [
                ['title' => 'Kompleks moliyaviy modellashtirish', 'text' => 'Tushum, operatsion xarajatlar, CAPEX, aylanma kapital va o‘zaro bog‘liq moliyaviy hisobotlarni qamrab olgan dinamik modellar.'],
                ['title' => 'Investitsiya samaradorligini baholash', 'text' => 'Moliyaviy-iqtisodiy ko‘rsatkichlar asosida loyiha hayotiyligi, rentabelligi, investitsiya daromadliligi va yaratiladigan qiymatni baholash.'],
                ['title' => 'Moliyalashtirish va qarz yukini tahlil qilish', 'text' => 'Moliyalashtirish ehtiyoji, o‘z va qarz mablag‘lari ssenariylari, qarzni qaytarish jadvali, CFADS va DSCRni baholash.'],
                ['title' => 'Ssenariy va sezgirlik tahlili', 'text' => 'Narxlar, ishlab chiqarish hajmi, OPEX, CAPEX va moliyalashtirish shartlari o‘zgarishining loyiha natijalariga ta’siri.'],
            ],
            'deliverables' => [
                'Foyda va zarar hisoboti, pul oqimi va balansi o‘zaro bog‘langan Excel modeli.',
                'Tizimlashtirilgan boshlang‘ich ma’lumotlar va operatsion prognozlar.',
                'CAPEX, OPEX va aylanma kapital hisob-kitoblari.',
                'NPV, IRR, o‘zini qoplash muddati va boshqa tegishli indikatorlar.',
                'Moliyalashtirish ehtiyoji va qarzni qaytarish jadvallari.',
                'Zarur hollarda CFADS va DSCR hisob-kitoblari.',
                'Ssenariy, sezgirlik va zararsizlik tahlili.',
                'Rahbariyat uchun moliyaviy xulosalar va dashboardlar.',
            ],
            'who' => 'Yangi investitsiyalar, biznesni kengaytirish yoki rivojlanish variantlarini baholayotgan loyiha tashabbuskorlari, korxonalar, investorlar va rahbarlar.',
            'cta' => [
                'title' => 'Boshlang‘ich ma’lumotlaringizni asoslangan investitsiya loyihasiga aylantiring.',
                'text' => 'Loyihangizni FinanceLab bilan muhokama qilib, investitsiya qarori uchun mustahkam moliyaviy asos yarating.',
                'button' => 'Loyihani muhokama qilish',
            ],
        ],
        'feasibility-studies' => [
            'title' => 'Texnik-iqtisodiy asoslash (TIA)',
            'lead' => 'Investitsiya loyihasini ishlab chiqish va asoslash uchun moliyaviy-iqtisodiy baholash o‘tkazamiz.',
            'overview_title' => 'Investitsiya loyihasining iqtisodiy asosini baholash.',
            'overview' => [
                'Istiqbolli g‘oya hali iqtisodiy samarali loyiha degani emas. TIA tijorat, texnik, ishlab chiqarish va moliyaviy parametrlarni birlashtiradi.',
                'Sanoat va boshqa kapital sig‘imi yuqori loyihalar uchun moliyaviy-iqtisodiy hisob-kitoblar tayyorlaymiz. Bozor ma’lumotlari, texnik parametrlar, kapitalga ehtiyoj, operatsion taxminlar va moliyalashtirish variantlarini birgalikda baholaymiz.',
                'Loyiha hayotiyligini baholash, muqobil variantlarni taqqoslash va rahbariyat, investor hamda kreditorlar uchun hujjat tayyorlashga ko‘maklashamiz.',
            ],
            'short' => [
                'Loyihani kompleks baholash (TIA/FS).',
                'Bozor, texnik va moliyaviy parametrlarning integratsiyasi.',
                'Loyiha iqtisodiyoti va investitsiya samaradorligi.',
                'Qaror qabul qiluvchilar uchun amaliy xulosalar.',
            ],
            'what' => [
                ['title' => 'Loyiha konsepsiyasi va iqtisodiy parametrlari', 'text' => 'Konsepsiya, ishlab chiqarish quvvati, mahsulot portfeli, amalga oshirish shartlari va iqtisodiy omillarni tahlil qilish.'],
                ['title' => 'Bozor va tijorat parametrlarini baholash', 'text' => 'Talab, narxlar, sotish hajmi, raqobat muhiti va tijorat imkoniyatlarini baholash.'],
                ['title' => 'Kapital va operatsion xarajatlarni baholash', 'text' => 'CAPEX, OPEX, amalga oshirish jadvali va aylanma kapital ehtiyojini tahlil qilish.'],
                ['title' => 'Moliyaviy-iqtisodiy baholash', 'text' => 'Rentabellik, investitsiya samaradorligi, moliyalashtirish ehtiyoji va risklarni baholash uchun moliyaviy model ishlab chiqish.'],
            ],
            'deliverables' => [
                'TIAning moliyaviy-iqtisodiy bo‘limlari.',
                'Texnik-iqtisodiy hisob-kitoblar va loyiha iqtisodiyoti.',
                'Bozor va tijorat parametrlarini baholash.',
                'Mavjud boshlang‘ich ma’lumotlar asosida CAPEX va OPEX hisob-kitoblari.',
                'Loyihaning integratsiyalashgan moliyaviy modeli.',
                'Investitsiya samaradorligi va moliyalashtirish ehtiyojini baholash.',
                'Ssenariy va sezgirlik tahlili.',
                'Investitsiya qarorlarini asoslovchi moliyaviy-iqtisodiy xulosalar.',
            ],
            'who' => 'Yangi ishlab chiqarish, kengaytirish va modernizatsiya loyihalarini amalga oshirayotgan korxonalar, investorlar va loyihalash tashkilotlari.',
            'cta' => [
                'title' => 'Investitsiya loyihangiz uchun mustahkam asos yarating.',
                'text' => 'FinanceLab katta kapital qo‘yilmalardan oldin loyihaning moliyaviy-iqtisodiy maqsadga muvofiqligini baholashga yordam beradi.',
                'button' => 'TIA tayyorlashni muhokama qilish',
            ],
        ],
        'independent-review' => [
            'title' => 'Mustaqil moliyaviy-iqtisodiy ekspertiza',
            'lead' => 'Moliyaviy modellar, TIA va investitsiya bo‘yicha taxminlarni xolis tekshiramiz. Kamchiliklar, xatarlar va tuzatish mumkin bo‘lgan jihatlarni ko‘rsatamiz.',
            'overview_title' => 'Mablag‘ ajratishdan oldin mustaqil baholash.',
            'overview' => [
                'Investitsiya qarorlari murakkab modellar va TIAga asoslanadi; puxta hujjatlarda ham muhim xatolar yoki yetarlicha asoslanmagan taxminlar bo‘lishi mumkin.',
                'FinanceLab loyihalar va ularga oid hujjatlarning mustaqil moliyaviy-iqtisodiy ekspertizasini amalga oshiradi.',
                'Taxminlar qanchalik asosli ekanini, hisob-kitoblarning o‘zaro mosligini va natijalarning iqtisodiy mantiqini tekshiramiz. Muhim kamchiliklar bo‘yicha dalillarga tayangan aniq tuzatishlar taklif qilamiz.',
            ],
            'short' => [
                'Mustaqil va xolis ekspertiza.',
                'Ma’lumotlar va hisob-kitoblarni tekshirish.',
                'Muhim risklar va kamchiliklarni aniqlash.',
                'Takomillashtirish bo‘yicha amaliy tavsiyalar.',
            ],
            'what' => [
                ['title' => 'Moliyaviy modellar ekspertizasi', 'text' => 'Model strukturasi, formulalari, hisob-kitob mantiqi, hisobotlar va ichki bog‘liqliklarni tekshirish.'],
                ['title' => 'Texnik-iqtisodiy asoslash ekspertizasi', 'text' => 'TIA moliyaviy-iqtisodiy bo‘limlari hamda texnik, tijorat va moliyaviy parametrlar muvofiqligini baholash.'],
                ['title' => 'Boshlang‘ich ma’lumotlar va xarajatlarni tekshirish', 'text' => 'Ishlab chiqarish prognozlari, narxlar, CAPEX, OPEX va aylanma kapitalni mavjud benchmarklar asosida tekshirish.'],
                ['title' => 'Investitsiya risklari va metodologiyani baholash', 'text' => 'Baholash metodologiyasi, diskont stavkalari, moliyalashtirish taxminlari, sezgirlik va moliyaviy risklarni tekshirish.'],
            ],
            'deliverables' => [
                'Mustaqil moliyaviy-iqtisodiy ekspertiza hisoboti.',
                'Moliyaviy model diagnostikasi va hisob-kitoblar tekshiruvi.',
                'Uslubiy xatolar va nomuvofiqliklarni aniqlash.',
                'Asosiy parametrlar va ularni tasdiqlovchi dalillarni baholash.',
                'Ishonchli ma’lumotlar mavjud bo‘lganda CAPEX va OPEX benchmark tahlili.',
                'NPV, IRR, WACC va moliyalashtirish ko‘rsatkichlarini tekshirish.',
                'Ustuvorlikka ko‘ra tuzatish tavsiyalari.',
                'Rahbariyat uchun muhim topilmalar va risklarning qisqa xulosasi.',
            ],
            'who' => 'Tasdiqlash va moliyalashtirishdan oldin mustaqil baholashga muhtoj tashabbuskorlar, korxonalar, investorlar va loyihalash tashkilotlari.',
            'cta' => [
                'title' => 'Qaror qabul qilishdan oldin kamchiliklarni aniqlang.',
                'text' => 'Loyihangiz bo‘yicha mustaqil moliyaviy-iqtisodiy bahoga ega bo‘ling.',
                'button' => 'Mustaqil ekspertiza bo‘yicha murojaat qilish',
            ],
        ],
        'business-diagnostics' => [
            'title' => 'Biznes diagnostikasi va moliyaviy tahlil',
            'lead' => 'Rentabellik, pul oqimi va biznesning uzoq muddatli qiymati nimalarga bog‘liqligini aniqlash uchun moliyaviy va operatsion natijalarni tahlil qilamiz.',
            'overview_title' => 'Natija nega o‘zgaryapti va uni qanday yaxshilash mumkin?',
            'overview' => [
                'Moliyaviy hisobot biznesda nima bo‘lganini ko‘rsatadi. Tahlil esa sababini, natija nimani anglatishini va nimani yaxshilash mumkinligini tushuntiradi.',
                'FinanceLab biznesning moliyaviy holati, operatsion natijalari va iqtisodiy samaradorligini tizimli diagnostika orqali baholaydi.',
                'Moliyaviy natijalarni biznes jarayonlari bilan bog‘lab, foyda o‘sishini cheklayotgan omillarni, samarasiz xarajatlarni va pul oqimidagi muammolarni aniqlaymiz.',
            ],
            'short' => [
                'Moliyaviy natijalar va tendensiyalar tahlili.',
                'Rentabellik, xarajatlar va birlik iqtisodiyoti.',
                'Pul oqimlari va aylanma kapital.',
                'Taqqoslama ko‘rsatkichlar va takomillashtirish yo‘nalishlari.',
            ],
            'what' => [
                ['title' => 'Moliyaviy hisobotlar tahlili', 'text' => 'P&L, balans va pul oqimlari hisoboti orqali natijalar, moliyaviy holat va tendensiyalarni baholash.'],
                ['title' => 'Rentabellik va xarajatlar tahlili', 'text' => 'Tushum, marjalar, xarajatlar tarkibi, unit economics va rentabellik omillarini tahlil qilish.'],
                ['title' => 'Pul oqimlari va aylanma kapital tahlili', 'text' => 'Pul oqimi, likvidlik, aylanma kapital samaradorligi va hisoblangan foyda bilan haqiqiy pul oqimi farqini baholash.'],
                ['title' => 'Samaradorlik diagnostikasi va taqqoslama tahlil', 'text' => 'KPI, samaradorlik va dinamikani baholash, ma’lumot bo‘lsa tarmoq bilan taqqoslash.'],
            ],
            'deliverables' => [
                'Biznes diagnostikasi bo‘yicha kompleks hisobot.',
                'Tarixiy moliyaviy natijalar va tendensiyalar tahlili.',
                'Rentabellik va xarajatlar tarkibini baholash.',
                'Likvidlik, qarz yuki va aylanma kapital tahlili.',
                'Moliyaviy koeffitsiyentlar, ROIC, ROE va ROA.',
                'ROIC, ROE, ROA va boshqa tegishli samaradorlik indikatorlarini baholash.',
                'Moliyaviy benchmarking va taqqoslashlar.',
                'Rahbariyat dashboardlari va vizual xulosalar.',
                'Yaxshilash imkoniyatlari va asosiy moliyaviy risklar.',
            ],
            'who' => 'Biznes natijalarini chuqurroq tushunishni istagan biznes egalari, korxonalar, rahbarlar va investorlar.',
            'cta' => [
                'title' => 'Moliyaviy hisobotlar ortidagi iqtisodiy mohiyatni anglang.',
                'text' => 'Moliyaviy natijalarga ta’sir qiluvchi omillar va samaradorlikni oshirish imkoniyatlarini aniqlang.',
                'button' => 'Biznes vazifalarini muhokama qilish',
            ],
        ],
        'data-analytics' => [
            'title' => 'Ma’lumotlar tahlili va vizualizatsiya',
            'lead' => 'Murakkab biznes ma’lumotlarini tartibga keltiramiz, tahlil qilamiz va xulosalarni interaktiv hisobotlarda ko‘rsatamiz.',
            'overview_title' => 'Biznes vazifalari uchun ma’lumotlar tahlili.',
            'overview' => [
                'Korxonalar katta hajmda ma’lumot yaratadi, lekin tarqoq manbalar va qo‘lda hisobot tayyorlash tahlilni qiyinlashtiradi.',
                'FinanceLab ma’lumotlarni tizimlashtirib, qayta ishlab va tahlil qilib, amaliy xulosalarga aylantiradi.',
                'Ma’lumotlarni Python’da qayta ishlaymiz, SQL bazalari bilan ishlaymiz va Power BI’da interaktiv panellar yaratamiz. Shu orqali ma’lumotga kirish va hisobot tayyorlashni yengillashtiramiz, biznes natijalarini tushunishga yordam beramiz.',
            ],
            'short' => [
                'Xom ma’lumotlarni amaliy xulosalarga aylantirish.',
                'Python, SQL va Power BI bo‘yicha ekspertiza.',
                'Rahbariyat uchun interaktiv boshqaruv panellari.',
                'Hisobot va biznesni tushunishni yaxshilash.',
            ],
            'what' => [
                ['title' => 'Ma’lumotlarni qayta ishlash va tayyorlash', 'text' => 'Turli manbalardagi ma’lumotlarni tozalash, tartibga solish, o‘zgartirish va birlashtirish.'],
                ['title' => 'Ma’lumotlar bazalari va SQL yechimlari', 'text' => 'SQL va MySQL yordamida ma’lumotlarni tashkil qilish, ajratib olish va tayyorlash.'],
                ['title' => 'Biznes ma’lumotlarini tahlil qilish', 'text' => 'Moliyaviy, tijorat va operatsion ma’lumotlardagi tendensiyalar va asosiy omillarni aniqlash.'],
                ['title' => 'Interaktiv dashboardlar va vizualizatsiya', 'text' => 'Power BI interaktiv dashboardlari va tushunarli vizual hisobotlarni yaratish.'],
            ],
            'deliverables' => [
                'Tozalangan va tizimlashtirilgan ma’lumotlar.',
                'Python ma’lumot qayta ishlash skriptlari.',
                'SQL so‘rovlari va bazaga asoslangan hisobot yechimlari.',
                'Ma’lumotlarning dastlabki tahlili va xulosalar.',
                'Power BI interaktiv dashboardlari.',
                'KPI monitoringi va biznes natijalari vizualizatsiyasi.',
                'Buyurtmachi ehtiyojiga mos tahliliy hisobotlar.',
                'Zarurat bo‘lsa hujjatlar va foydalanuvchi yo‘riqnomalari.',
            ],
            'who' => 'Samaraliroq hisobotga ehtiyoj sezayotgan korxonalar, moliya va sotuv bo‘limlari.',
            'cta' => [
                'title' => 'Ma’lumotlaringiz biznesingiz uchun ishlasin.',
                'text' => 'Tarqoq axborotni foydali tahlil va amaliy vizual yechimlarga aylantiring.',
                'button' => 'Ma’lumotlar bilan ishlash vazifalarini muhokama qilish',
            ],
        ],
        'website-development' => [
            'title' => 'Korporativ veb-saytlarni yaratish va texnik qo‘llab-quvvatlash',
            'lead' => 'Kompaniya va uning xizmatlarini aniq tanishtiradigan, biznes rivojiga xizmat qiladigan korporativ saytlar yaratamiz.',
            'overview_title' => 'Kompaniyangiz uchun professional sayt.',
            'overview' => [
                'Korporativ sayt tashrif qog‘ozidan kengroq: u tajribani namoyish etadi va ishonchni mustahkamlaydi.',
                'Menyusi tushunarli, dizayni zamonaviy va mazmuni mijoz savollariga javob beradigan korporativ saytlar yaratamiz.',
                'Yondashuvimiz dizayn, funksionallik va texnik qo‘llab-quvvatlashni birlashtiradi.',
            ],
            'short' => [
                'Biznes uchun professional veb-saytlar.',
                'Zamonaviy, moslashuvchan va qulay.',
                'Asosiy funksionallik va SEO asoslari.',
                'Doimiy texnik xizmat va qo‘llab-quvvatlash.',
            ],
            'what' => [
                ['title' => 'Korporativ veb-saytni rejalashtirish', 'text' => 'Biznes maqsadlariga mos sayt strukturasi va kontent arxitekturasini ishlab chiqish.'],
                ['title' => 'Veb-sayt dizayni va ishlab chiqish', 'text' => 'Kompaniya brendi va imkoniyatlarini aks ettiruvchi zamonaviy, moslashuvchan saytlar.'],
                ['title' => 'Sayt funksionalligi va SEO asoslari', 'text' => 'Murojaat formalari, ko‘p tilli struktura va texnik SEO asoslari.'],
                ['title' => 'Saytga texnik xizmat va qo‘llab-quvvatlash', 'text' => 'Kontentni yangilash, texnik xizmat va funksiyalarni takomillashtirish.'],
            ],
            'deliverables' => [
                'Individual strukturaga ega professional korporativ sayt.',
                'Kompyuter, planshet va telefon uchun moslashuvchan dizayn.',
                'Brend uslubi va vizual identifikatsiyani integratsiya qilish.',
                'Xizmatlar, portfel, maqolalar va aloqa sahifalari.',
                'Zarurat bo‘lsa ko‘p tilli sayt strukturasi.',
                'Murojaat formalari va asosiy funksiyalar.',
                'Texnik SEO va indeksatsiya sozlamalari.',
                'Kelishilgan shartlar asosida saytga xizmat ko‘rsatish va texnik yordam.',
            ],
            'who' => 'Korxonalar, konsalting firmalari va professional tashkilotlar.',
            'cta' => [
                'title' => 'Biznesingiz darajasiga mos raqamli imij yarating.',
                'text' => 'Professional korporativ sayt orqali tajriba va imkoniyatlaringizni namoyish eting.',
                'button' => 'Saytingizni muhokama qilish',
            ],
        ],
    ],

    'legal' => [
        'privacy' => [
            'updated' => 'Yangilangan: 2026-yil noyabr',
            'intro' => 'FinanceLab maxfiyligingizni hurmat qiladi va shaxsiy maʼlumotlar hamda maxfiy biznes hujjatlarini himoya qilish muhimligini tan oladi. Ushbu Siyosat financelab.uz orqali yuborilgan axborot qanday toʻplanishi, ishlatilishi va qayta ishlanishini tushuntiradi.',
            'short_title' => 'Qisqacha',
            'short' => [
                'Biz faqat siz taqdim etgan maʼlumotlarni va asosiy texnik maʼlumotlarni toʻplaymiz.',
                'Ulardan soʻrovingizga javob berish va xizmatlarimizni koʻrsatish uchun foydalanamiz.',
                'Loyihangiz haqidagi maʼlumotlar maxfiy tarzda qayta ishlanadi.',
                'Maʼlumotlaringizni sotmaymiz.',
                'Maʼlumotlaringizni boshqarish uchun biz bilan bogʻlanishingiz mumkin.',
            ],
            'sections' => [
                ['title' => '1. Qanday ma’lumotlarni yig‘amiz', 'text' => 'Biz FinanceLab bilan bogʻlanganingizda ixtiyoriy taqdim etgan maʼlumotlarni toʻplashimiz mumkin: ism va aloqa maʼlumotlari, tashkilot nomi, qiziqish yoʻnalishi, loyiha tavsifi va xabaringizdagi boshqa maʼlumotlar, shuningdek yuborgan hujjat va fayllaringiz. Sayt oʻz ishi va xavfsizligi uchun texnik axborotni ham qayta ishlashi mumkin: IP-manzillar, brauzer maʼlumotlari va kirish jurnallari.'],
                ['title' => '2. Ma’lumotlaringizdan qanday foydalanamiz', 'text' => 'Biz axborotdan soʻrovingizga javob berish, loyiha ehtiyojlarini tushunish, takliflar tayyorlash va mumkin boʻlgan hamkorlikni muhokama qilish, kelishilgan xizmatlarni koʻrsatish (konsalting, tahlil, taʼlim yoki raqamli yechimlar), sayt ishi va xavfsizligini taʼminlash hamda amaldagi huquqiy majburiyatlarni bajarish uchun foydalanamiz.'],
                ['title' => '3. Biznes ma’lumotlarining maxfiyligi', 'text' => 'Moliyaviy modellar, TIA, investitsion takliflar va boshqa hujjatlar tijorat jihatdan nozik axborotni oʻz ichiga olishi mumkinligini tushunamiz. Bunday axborot tegishli maxfiylik bilan qayta ishlanadi va faqat soʻrovingiz yoki hamkorligingiz bilan bogʻliq maqsadlarda ishlatiladi. Zarur boʻlsa, batafsil hujjatlar almashinuvidan oldin alohida maxfiylik shartnomasi (NDA) tuzilishi mumkin.'],
                ['title' => '4. Ma’lumotlarni boshqa tomonlarga berish', 'text' => 'FinanceLab shaxsiy maʼlumotlarni sotmaydi. Axborot ishonchli xizmat koʻrsatuvchilar (masalan, sayt xostingi va pochta xizmatlari) tomonidan tegishli maxfiylik va maʼlumotlarni himoya qilish talablari asosida qayta ishlanishi yoki qonun talab qilganda yoki kelishilgan hamkorlikni bajarish uchun oshkor qilinishi mumkin.'],
                ['title' => '5. Ma’lumotlarni saqlash va himoya qilish', 'text' => 'Axborotni ruxsatsiz kirish, oshkor qilish, oʻzgartirish yoki yoʻqotishdan himoya qilish uchun oqilona tashkiliy va texnik choralar qoʻllaymiz. Axborot faqat toʻplash maqsadlariga erishish, biznes yozuvlarini yuritish yoki huquqiy majburiyatlarni bajarish uchun zarur boʻlgan muddatgacha saqlanadi.'],
                ['title' => '6. Cookie fayllari va sayt texnologiyalari', 'text' => 'Sayt oʻz ishi, til sozlamalari va xavfsizligi uchun zarur cookies va shunga oʻxshash texnologiyalardan foydalanishi mumkin. Kelajakda tahlil yoki boshqa ixtiyoriy texnologiyalarni joriy qilsak, ushbu Siyosat yangilanadi va zarur boʻlsa, sizning roziligingiz soʻraladi.'],
                ['title' => '7. Huquqlaringiz', 'text' => 'Amaldagi maʼlumotlarni himoya qilish qonunchiligiga muvofiq siz shaxsiy maʼlumotlaringizga kirishni soʻrash, ularni tuzatish yoki oʻchirishni talab qilish, qayta ishlashni cheklash yoki roziligingizni qaytarib olish huquqiga ega boʻlishingiz mumkin. Ushbu sahifadagi kontaktlar orqali biz bilan bogʻlanishingiz mumkin.'],
                ['title' => '8. Siyosatga kiritiladigan o‘zgarishlar', 'text' => 'Xizmatlarimiz, sayt ishi yoki qonunchilik talablaridagi oʻzgarishlarni aks ettirish uchun ushbu Maxfiylik siyosatini yangilashimiz mumkin. Eng soʻnggi versiya har doim ushbu sahifada yangilangan sana bilan mavjud boʻladi.'],
            ],
        ],
        'terms' => [
            'updated' => 'Yangilangan: 2026-yil noyabr',
            'intro' => '',
            'short_title' => 'Qisqacha',
            'short' => [
                'Informatsion va taʼlimiy kontent.',
                'Investitsion tavsiya emas.',
                'Professional xizmatlar alohida kelishiladi.',
                'Intellektual mulkka hurmat.',
            ],
            'sections' => [
                ['title' => 'Axborot materiallari', 'text' => 'FinanceLab tahliliy, ta’limiy va tadqiqot materiallarini umumiy ma’lumot berish maqsadida e’lon qiladi. Bu materiallar individual investitsiya tavsiyasi emas va moliyaviy natijalarni kafolatlamaydi.'],
                ['title' => 'Professional xizmatlar', 'text' => 'Professional xizmatlarning hajmi, natijalari, narxi va masʼuliyati alohida kelishiladi. Soʻrov yuborish shartnoma munosabatlarini yaratmaydi.'],
                ['title' => 'Intellektual mulk', 'text' => 'FinanceLabning original kontenti va brendi amaldagi intellektual mulk huquqlari bilan himoyalangan. Materiallarga tegishli manba koʻrsatilgan holda havola qilish mumkin. Tijoriy koʻpaytirish, qonunda boshqacha ruxsat berilmagan boʻlsa, oldindan ruxsat talab qiladi.'],
                ['title' => 'Aniqlik va tashqi manbalar', 'text' => 'FinanceLab aniq va ishonchli axborot taqdim etishga intiladi. Biroq nashr etilgan tahlillar farazlar, mavjud maʼlumotlar va oʻzgaruvchan iqtisodiy sharoitlarga bogʻliq boʻlishi mumkin. Tashqi materiallar oʻz egalarining huquqlarida qoladi.'],
            ],
        ],
    ],
];
