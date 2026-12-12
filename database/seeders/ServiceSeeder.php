<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

/**
 * Seeds the service catalogue (App\Models\Tag) in hy, ru and en, in display order.
 * Existing services (matched by slug) are left alone, so edits made in Nova are never overwritten.
 */
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->services() as $slug => $data) {
            Tag::withoutGlobalScopes()->firstOrCreate(['slug' => $slug], $data + ['is_active' => true]);
        }
    }

    public function services(): array
    {
        return [
            'web-development' => [
                'discipline' => 'technology',
                'name' => ['hy' => 'Կայքերի ստեղծում և ծրագրավորում', 'ru' => 'Разработка сайтов', 'en' => 'Web Development'],
                'summary' => [
                    'hy' => 'Ստեղծում ենք բիզնեսի նպատակներին և գործառնական պահանջներին համապատասխան կայքեր՝ ներկայացուցչական էջերից մինչև բազմալեզու և անհատական կառավարման համակարգերով հարթակներ։ Կարևորում ենք արտաքին տեսքը, տեխնիկական աշխատանքը, բովանդակության կազմակերպումը, օգտագործման հարմարավետությունը, որոնողական օպտիմալացման հիմքերը և հետագա զարգացման հնարավորությունները։ Ըստ նախագծի՝ ապահովում ենք կայքի բովանդակությունն ինքնուրույն կառավարելու լայն հնարավորություններ։',
                    'ru' => 'Создаём сайты, которые отвечают целям и рабочим задачам бизнеса: от представительских страниц до многоязычных платформ с индивидуальной системой управления. Мы уделяем внимание внешнему виду, технической работе, организации контента, удобству использования, основам поисковой оптимизации и возможностям дальнейшего развития. В зависимости от проекта даём широкие возможности самостоятельно управлять содержимым сайта.',
                    'en' => 'We build websites that match a business\'s goals and day-to-day needs, from company pages to multilingual platforms with custom content management systems. We pay attention to design, technical quality, content structure, ease of use, search optimization foundations and room to grow. Depending on the project, we give you broad control to manage the website\'s content yourself.',
                ],
                'body' => [
                    'hy' => '<h2>Սկսեք ձեր բիզնեսի թվային ներկայությունը սեփական կայքից։</h2>
<p>Նոր կայք ստեղծելու կամ գործողը վերակառուցելու ժամանակ կարևոր է ոչ միայն դիզայնը։ Կայքը պետք է հասկանալի ներկայացնի ձեր գործունեությունը, օգնի հաճախորդին գտնել անհրաժեշտ տեղեկատվությունը և ապահովի ձեզ համար հարմար կառավարման հնարավորություններ։</p>
<p>I MUST-ում մենք ստեղծում ենք բիզնեսի իրական կարիքներին համապատասխան կայքեր։ Աշխատանքը սկսում ենք ընկերության գործունեության, ծառայությունների և նպատակների ուսումնասիրությունից, ապա մշակում համապատասխան կառուցվածքն ու տեխնիկական լուծումը։</p>
<p>Մեր կայքերը կարող են ներառել անհատական դիզայն, բազմալեզու բովանդակություն, հարմար կառավարման համակարգեր, SEO հիմքեր, առցանց գրանցման կամ պատվերի գործառույթներ և այլ հնարավորություններ։</p>
<h2>Կառավարեք ձեր կայքի բովանդակությունն ինքնուրույն։</h2>
<p>Կառավարման համակարգը մշակում ենք ըստ նախագծի պահանջների, որպեսզի կայքի հանձնումից հետո կարողանաք ինքնուրույն խմբագրել համաձայնեցված էջերն ու բովանդակությունը՝ առանց ամեն փոփոխության համար ծրագրավորողի դիմելու։</p>
<h2>Ինչ կարող է ներառել աշխատանքը</h2>
<ul>
<li>Նախնական հանդիպում մարքեթինգային ստրատեգի և ծրագրավորողի հետ՝ ձեր բիզնեսին, թիմին, պատմությանը, ծառայություններին և նպատակներին ծանոթանալու համար</li>
<li>Անհատական frontend և backend ծրագրավորում, այդ թվում՝ Laravel և Nova կառավարման վահանակներ, երբ դրանք համապատասխանում են նախագծին</li>
<li>Անհատական դիզայն, բոլոր սարքերին հարմարեցված կառուցվածք և բազմալեզու բովանդակություն՝ ըստ պայմանավորվածության</li>
<li>Համաձայնեցված էջային կառուցվածք, բովանդակության տեղադրում, SEO մետատվյալներ և տեխնիկական SEO հիմքեր</li>
<li>Կառավարման համակարգ, որով կարող եք ինքնուրույն խմբագրել համաձայնեցված բովանդակությունը՝ առանց սովորական փոփոխությունների համար ծրագրավորողի դիմելու</li>
<li>Առցանց գրանցումներ, պատվերներ, վճարումներ, որոնում, ֆիլտրեր, հաշվիչներ և ինտեգրացիաներ՝ ըստ անհրաժեշտության</li>
<li>Ուղեցույց կայքի հանձնման ժամանակ, իսկ ցանկության դեպքում՝ հետագա զարգացում և սպասարկում</li>
</ul>
<p>Կայքը կարող եք պատվիրել որպես առանձին ծառայություն։ Հանձնումից հետո, ըստ ցանկության, աշխատանքը կարող ենք շարունակել SEO-ի, սոցիալական մեդիայի, Google Business Profile-ի, գովազդի, բովանդակության և սպասարկման ուղղություններով։</p>
<h2>Ինչպե՞ս է ձևավորվում նախագծի արժեքը։</h2>
<p>Առաջարկում ենք կազմակերպել հանդիպում մեր ստրատեգի և ծրագրավորողի հետ՝ ձեր կայքի գաղափարը, անհրաժեշտ գործառույթներն ու տեխնիկական լուծումները քննարկելու, ինչպես նաև նախագծի արժեքը հստակեցնելու համար։</p>',
                    'ru' => '<h2>Начните цифровое присутствие вашего бизнеса с собственного сайта.</h2>
<p>При создании нового сайта или переработке существующего важен не только дизайн. Сайт должен понятно рассказывать о вашей деятельности, помогать клиенту находить нужную информацию и давать вам удобные возможности управления.</p>
<p>В I MUST мы создаём сайты под реальные потребности бизнеса. Работу начинаем с изучения деятельности компании, её услуг и целей, а затем разрабатываем подходящую структуру и техническое решение.</p>
<p>Наши сайты могут включать индивидуальный дизайн, многоязычный контент, удобные системы управления, основы SEO, функции онлайн-записи или заказа и другие возможности.</p>
<h2>Управляйте содержимым сайта самостоятельно.</h2>
<p>Систему управления мы разрабатываем под требования проекта, чтобы после сдачи сайта вы могли сами редактировать согласованные страницы и контент, не обращаясь к разработчику ради каждого изменения.</p>
<h2>Что может входить в работу</h2>
<ul>
<li>Первая встреча с маркетинговым стратегом и разработчиком, чтобы познакомиться с вашим бизнесом, командой, историей, услугами и целями</li>
<li>Индивидуальная frontend- и backend-разработка, в том числе админ-панели на Laravel и Nova, когда они подходят проекту</li>
<li>Индивидуальный дизайн, адаптивная вёрстка и многоязычный контент по договорённости</li>
<li>Согласованная структура страниц, наполнение контентом, SEO-метаданные и технические основы SEO</li>
<li>Система управления, в которой вы сами редактируете согласованный контент, не обращаясь к разработчику ради обычных изменений</li>
<li>Онлайн-запись, заказы, оплата, поиск, фильтры, калькуляторы и интеграции, если они нужны</li>
<li>Инструкции при передаче сайта, а также дальнейшее развитие и поддержка по желанию</li>
</ul>
<p>Сайт можно заказать как отдельную услугу. После сдачи по желанию мы можем продолжить работу над SEO, соцсетями, Google Business Profile, рекламой, контентом и поддержкой.</p>
<h2>Как формируется стоимость проекта?</h2>
<p>Мы предлагаем встретиться с нашим стратегом и разработчиком, чтобы обсудить идею сайта, нужные функции и технические решения, а также уточнить стоимость проекта.</p>',
                    'en' => '<h2>Start your business\'s digital presence with a website of your own.</h2>
<p>When you build a new website or rebuild an existing one, design is not the only thing that matters. A website should explain what you do clearly, help customers find the information they need and give you convenient ways to manage it.</p>
<p>At I MUST, we build websites around the real needs of a business. We start by studying the company\'s work, services and goals, then design the right structure and technical solution.</p>
<p>Our websites can include custom design, multilingual content, easy-to-use content management systems, SEO foundations, online booking or ordering and other features.</p>
<h2>Manage your website\'s content yourself.</h2>
<p>We build the content management system around the project\'s requirements, so after handover you can edit the agreed pages and content on your own, without calling a developer for every change.</p>
<h2>What the work can include</h2>
<ul>
<li>An initial meeting with a marketing strategist and a developer to learn about your business, team, history, services and goals</li>
<li>Custom frontend and backend development, including Laravel and Nova admin panels where they fit the project</li>
<li>Custom design, responsive layouts and multilingual content, as agreed</li>
<li>An agreed page structure, content population, SEO metadata and technical SEO foundations</li>
<li>A content management system that lets you edit the agreed content yourself, without a developer for routine changes</li>
<li>Online appointments, orders, payments, search, filters, calculators and integrations where needed</li>
<li>Handover guidance, with further development and maintenance available if you need them</li>
</ul>
<p>You can order a website as a standalone service. After handover, we can continue with SEO, social media, Google Business Profile, advertising, content and maintenance if you wish.</p>
<h2>How is the project price set?</h2>
<p>We suggest a meeting with our strategist and developer to discuss your website idea, the features you need and the technical options, and to agree on the project price.</p>',
                ],
                'cta_label' => ['hy' => 'Քննարկել կայքի նախագիծը', 'ru' => 'Обсудить проект сайта', 'en' => 'Discuss your website project'],
                'meta_title' => ['hy' => 'Կայքերի ստեղծում և կառավարում', 'ru' => 'Разработка сайтов и системы управления', 'en' => 'Website Development and Management'],
                'meta_description' => ['hy' => 'Բազմալեզու կայքեր՝ անհատական դիզայնով, հարմար կառավարման համակարգով և SEO հիմքերով։ Նախագծի արժեքը որոշվում է ստրատեգի և ծրագրավորողի հետ հանդիպումից հետո։', 'ru' => 'Многоязычные сайты с индивидуальным дизайном, удобной системой управления и основами SEO. Стоимость определяется после встречи со стратегом и разработчиком.', 'en' => 'Multilingual websites with custom design, an easy content management system and SEO foundations. The price is agreed after a meeting with our strategist and developer.'],
            ],
            'seo' => [
                'discipline' => 'technology',
                'name' => ['hy' => 'SEO և որոնողական տեսանելիություն', 'ru' => 'SEO и видимость в поиске', 'en' => 'SEO & Search Visibility'],
                'summary' => [
                    'hy' => 'Աշխատում ենք կայքերի տեխնիկական և բովանդակային օպտիմալացման ուղղությամբ՝ նպաստելով որոնողական համակարգերում դրանց հասանելիության և բովանդակության որակի բարելավմանը։ Կարող է ներառել SEO աուդիտ, բանալի հարցումների ուսումնասիրություն, կայքի կառուցվածքի օպտիմալացում, էջերի բովանդակության մշակում, ներքին հղումներ և արդյունքների վերլուծություն։',
                    'ru' => 'Занимаемся технической и контентной оптимизацией сайтов, чтобы улучшить их видимость в поисковых системах и качество контента. Работа может включать SEO-аудит, исследование ключевых запросов, оптимизацию структуры сайта, подготовку контента страниц, внутреннюю перелинковку и анализ результатов.',
                    'en' => 'We work on the technical and content optimization of websites to improve how they appear in search engines and the quality of their content. The work can include an SEO audit, keyword research, site structure optimization, page content development, internal linking and results analysis.',
                ],
                'body' => [
                    'hy' => '<h2>Ինչ կարող է ներառել աշխատանքը</h2>
<ul>
<li>SEO աուդիտ</li>
<li>Բանալի հարցումների ուսումնասիրություն</li>
<li>Կայքի կառուցվածքի օպտիմալացում</li>
<li>Էջերի բովանդակության մշակում</li>
<li>Ներքին հղումներ</li>
<li>Արդյունքների վերլուծություն</li>
</ul>
<p>Աշխատանքների կազմը որոշվում է կայքի ընթացիկ վիճակի և ձեր նպատակների ուսումնասիրությունից հետո։ Նոր <a href="/services/web-development">կայք ստեղծելիս</a> SEO հիմքերը դնում ենք դեռ մշակման փուլում։</p>',
                    'ru' => '<h2>Что может входить в работу</h2>
<ul>
<li>SEO-аудит</li>
<li>Исследование ключевых запросов</li>
<li>Оптимизация структуры сайта</li>
<li>Подготовка контента страниц</li>
<li>Внутренняя перелинковка</li>
<li>Анализ результатов</li>
</ul>
<p>Состав работ определяется после изучения текущего состояния сайта и ваших целей. При <a href="/ru/services/web-development">создании нового сайта</a> мы закладываем основы SEO ещё на этапе разработки.</p>',
                    'en' => '<h2>What the work can include</h2>
<ul>
<li>An SEO audit</li>
<li>Keyword research</li>
<li>Site structure optimization</li>
<li>Page content development</li>
<li>Internal linking</li>
<li>Results analysis</li>
</ul>
<p>The scope of work is set after we review your website\'s current state and your goals. When we <a href="/en/services/web-development">build a new website</a>, we lay the SEO foundations during development.</p>',
                ],
                'cta_label' => ['hy' => 'Քննարկել ձեր կայքի SEO-ն', 'ru' => 'Обсудить SEO вашего сайта', 'en' => 'Discuss your website\'s SEO'],
                'meta_title' => ['hy' => 'SEO՝ տեխնիկական և բովանդակային օպտիմալացում', 'ru' => 'SEO: техническая и контентная оптимизация', 'en' => 'SEO: Technical and Content Optimization'],
                'meta_description' => ['hy' => 'SEO աուդիտ, բանալի հարցումների ուսումնասիրություն, կայքի կառուցվածքի և բովանդակության օպտիմալացում՝ որոնողական համակարգերում ավելի լավ տեսանելիության համար։', 'ru' => 'SEO-аудит, исследование ключевых запросов, оптимизация структуры и контента сайта для лучшей видимости в поисковых системах.', 'en' => 'SEO audits, keyword research, and site structure and content optimization for better visibility in search engines.'],
            ],
            'marketing-strategy' => [
                'discipline' => 'strategy',
                'name' => ['hy' => 'Մարքեթինգային ռազմավարություն և հետազոտություն', 'ru' => 'Маркетинговая стратегия и исследования', 'en' => 'Marketing Strategy & Research'],
                'summary' => [
                    'hy' => 'Ուսումնասիրում ենք շուկան, մրցակցային միջավայրը, թիրախային լսարաններն ու բիզնեսի հնարավորությունները՝ մշակելով նպատակներին համապատասխան մարքեթինգային լուծումներ։ Աջակցում ենք բրենդի դիրքավորմանը, հաղորդակցման ուղղությունների որոշմանը, արշավների պլանավորմանը և արդյունավետության գնահատմանը։',
                    'ru' => 'Изучаем рынок, конкурентную среду, целевые аудитории и возможности бизнеса и разрабатываем маркетинговые решения под ваши цели. Помогаем с позиционированием бренда, выбором направлений коммуникации, планированием кампаний и оценкой их эффективности.',
                    'en' => 'We study the market, the competition, target audiences and the business\'s opportunities to develop marketing solutions that fit its goals. We support brand positioning, choosing communication directions, campaign planning and measuring effectiveness.',
                ],
            ],
            'social-media-marketing' => [
                'discipline' => 'strategy',
                'name' => ['hy' => 'Սոցիալական մեդիայի մարքեթինգ', 'ru' => 'Маркетинг в социальных сетях', 'en' => 'Social Media Marketing'],
                'summary' => [
                    'hy' => 'Մշակում և իրականացնում ենք սոցիալական մեդիայի հաղորդակցման ռազմավարություններ։ Աշխատում ենք էջերի կառուցվածքի, բովանդակության պլանավորման, հրապարակումների պատրաստման, լսարանի հետ հաղորդակցության և արդյունքների վերլուծության ուղղություններով։',
                    'ru' => 'Разрабатываем и реализуем стратегии коммуникации в социальных сетях. Работаем со структурой страниц, планированием контента, подготовкой публикаций, общением с аудиторией и анализом результатов.',
                    'en' => 'We develop and run social media communication strategies. We work on page structure, content planning, preparing posts, engaging with your audience and analyzing results.',
                ],
            ],
            'meta-ads' => [
                'discipline' => 'strategy',
                'name' => ['hy' => 'Meta Ads և թիրախային գովազդ', 'ru' => 'Meta Ads и таргетированная реклама', 'en' => 'Meta Ads & Paid Social'],
                'summary' => [
                    'hy' => 'Պլանավորում, ստեղծում և կառավարում ենք Facebook-ի ու Instagram-ի գովազդային արշավներ՝ հաշվի առնելով բիզնեսի նպատակները, լսարանները, առաջարկը և գովազդային բյուջեն։ Կատարում ենք փորձարկումներ, վերլուծում արդյունքները և անհրաժեշտության դեպքում փոփոխում արշավների կառուցվածքը։ Գովազդային բյուջեն և ծառայության արժեքը տարբեր հասկացություններ են։',
                    'ru' => 'Планируем, создаём и ведём рекламные кампании в Facebook и Instagram с учётом целей бизнеса, аудиторий, предложения и рекламного бюджета. Проводим тесты, анализируем результаты и при необходимости меняем структуру кампаний. Рекламный бюджет и стоимость услуги не одно и то же.',
                    'en' => 'We plan, create and manage Facebook and Instagram ad campaigns based on the business\'s goals, audiences, offer and ad budget. We run tests, analyze results and adjust the campaign structure when needed. The ad budget and the service fee are two separate things.',
                ],
            ],
            'google-ads' => [
                // Draft until delivery of this service is confirmed.
                'is_active' => false,
                'discipline' => 'strategy',
                'name' => ['hy' => 'Google Ads', 'ru' => 'Google Ads', 'en' => 'Google Ads'],
                'summary' => [
                    'hy' => 'Կազմակերպում ենք Google Ads գովազդային արշավներ՝ համապատասխան որոնումների և այլ կիրառելի գովազդային ձևաչափերի միջոցով հնարավոր հաճախորդներին հասնելու նպատակով։ Կարող է ներառել բանալի հարցումների ուսումնասիրություն, հայտարարությունների պատրաստում, արշավների կառավարում և արդյունավետության վերլուծություն։',
                    'ru' => 'Организуем рекламные кампании в Google Ads, чтобы находить потенциальных клиентов через релевантные поисковые запросы и другие подходящие рекламные форматы. Работа может включать исследование ключевых запросов, подготовку объявлений, управление кампаниями и анализ эффективности.',
                    'en' => 'We set up Google Ads campaigns to reach potential customers through relevant searches and other suitable ad formats. The work can include keyword research, writing ads, campaign management and performance analysis.',
                ],
            ],
            'local-seo' => [
                'discipline' => 'technology',
                'name' => ['hy' => 'Google Business Profile և տեղային SEO', 'ru' => 'Google Business Profile и локальное SEO', 'en' => 'Local SEO'],
                'summary' => [
                    'hy' => 'Ստեղծում, կարգավորում և օպտիմալացնում ենք Google Business Profile-ները՝ ապահովելով կազմակերպության մասին ճշգրիտ ու արդիական տեղեկատվության ներկայացումը։ Աշխատում ենք ծառայությունների նկարագրությունների, լուսանկարների, հրապարակումների և տեղային որոնողական ներկայության զարգացման ուղղությամբ։',
                    'ru' => 'Создаём, настраиваем и оптимизируем профили Google Business Profile, чтобы информация о компании была точной и актуальной. Работаем с описаниями услуг, фотографиями, публикациями и развитием присутствия в локальном поиске.',
                    'en' => 'We create, set up and optimize Google Business Profiles so that information about your organization is accurate and up to date. We work on service descriptions, photos, posts and growing your presence in local search.',
                ],
            ],
            'branding-graphic-design' => [
                'discipline' => 'content',
                'name' => ['hy' => 'Բրենդինգ և գրաֆիկական դիզայն', 'ru' => 'Брендинг и графический дизайн', 'en' => 'Branding & Graphic Design'],
                'summary' => [
                    'hy' => 'Մշակում ենք բրենդի վիզուալ ինքնություն, լոգոներ, գունային համակարգեր, սոցիալական մեդիայի դիզայններ, գովազդային նյութեր և ներկայացուցչական ձևավորումներ։ Կարևորում ենք միասնական ոճը, ճանաչելիությունը և հաղորդակցման նպատակներին համապատասխանությունը։',
                    'ru' => 'Разрабатываем визуальную идентичность бренда, логотипы, цветовые системы, дизайн для соцсетей, рекламные и презентационные материалы. Для нас важны единый стиль, узнаваемость и соответствие целям коммуникации.',
                    'en' => 'We design visual identities, logos, color systems, social media graphics, advertising materials and presentation designs. We focus on a consistent style, recognition and alignment with your communication goals.',
                ],
            ],
            'print-editorial-design' => [
                'discipline' => 'content',
                'name' => ['hy' => 'Տպագրական և ներկայացուցչական դիզայն', 'ru' => 'Полиграфический и презентационный дизайн', 'en' => 'Print & Editorial Design'],
                'summary' => [
                    'hy' => 'Պատրաստում ենք կատալոգների, մենյուների, բուկլետների, փաթեթավորման և այլ տպագրական նյութերի դիզայններ՝ հաշվի առնելով բրենդի ինքնությունը, տեղեկատվության ընթեռնելիությունն ու տպագրական պահանջները։',
                    'ru' => 'Создаём дизайн каталогов, меню, буклетов, упаковки и других печатных материалов с учётом идентичности бренда, читаемости информации и требований печати.',
                    'en' => 'We design catalogues, menus, brochures, packaging and other print materials, taking into account your brand identity, readability and print requirements.',
                ],
            ],
            'photo-video-production' => [
                'discipline' => 'content',
                'name' => ['hy' => 'Ֆոտո և վիդեոարտադրություն', 'ru' => 'Фото- и видеопроизводство', 'en' => 'Photo & Video Production'],
                'summary' => [
                    'hy' => 'Կազմակերպում ենք ապրանքների, ծառայությունների, մասնագետների և կազմակերպությունների ֆոտո ու վիդեոնկարահանումներ։ Ստեղծում ենք ներկայացուցչական տեսանյութեր, գովազդային հոլովակներ, մասնագիտական բովանդակություն, ուղղահայաց և հորիզոնական տեսանյութեր։',
                    'ru' => 'Организуем фото- и видеосъёмку товаров, услуг, специалистов и компаний. Создаём представительские видео, рекламные ролики, профессиональный контент, вертикальные и горизонтальные видео.',
                    'en' => 'We organize photo and video shoots for products, services, specialists and organizations. We create company videos, commercials, professional content, and vertical and horizontal videos.',
                ],
            ],
            'i-must-talks' => [
                'discipline' => 'content',
                'name' => ['hy' => 'Մասնագիտական հարցազրույցներ և տեսահաղորդումներ', 'ru' => 'Профессиональные интервью и видеопрограммы', 'en' => 'I MUST Talks'],
                'summary' => [
                    'hy' => 'Պատրաստում ենք մասնագիտական թեմաներով կառուցվածքային հարցազրույցներ և ներկայացուցչական տեսահաղորդումներ՝ թեմայի և հարցաշարի մշակմամբ, հաղորդավարի մասնակցությամբ, նկարահանմամբ, մոնտաժով ու լրացուցիչ ձևաչափերով՝ ըստ պայմանավորվածության։',
                    'ru' => 'Готовим структурированные интервью на профессиональные темы и представительские видеопрограммы: с разработкой темы и вопросов, участием ведущего, съёмкой, монтажом и дополнительными форматами по договорённости.',
                    'en' => 'We produce structured interviews on professional topics and video programs, including topic and question development, a host, filming, editing and additional formats as agreed.',
                ],
                'body' => [
                    'hy' => '<h2>Ձեր մասնագիտական փորձը՝ ամբողջական տեսապատմության ձևաչափով</h2>
<p>Ամեն մասնագետ չէ, որ ակտիվ է սոցիալական մեդիայում։ Բայց յուրաքանչյուր մասնագիտական ոլորտում կան թեմաներ, որոնց շուրջ խորքային ու հասկանալի քննարկումները կարող են օգտակար լինել լայն լսարանի համար։</p>
<p>I MUST Talks-ը նախատեսված է մասնագետների, բժիշկների, կազմակերպությունների ղեկավարների և ոլորտային փորձագետների համար, որոնք ցանկանում են ներկայացնել իրենց գիտելիքները, փորձառությունն ու մասնագիտական մոտեցումները։</p>
<h2>Հիմնական ձևաչափը</h2>
<p>Մոտ 30 րոպե տևողությամբ կառուցվածքային հարցազրույց՝ նախապես ընտրված մասնագիտական թեմայի շուրջ։ Հարցազրույցը վարում է լրագրող և հաղորդավար, իսկ թեման, հարցաշարը և քննարկման տրամաբանությունը նախապես համաձայնեցվում են մասնակցի հետ։</p>
<p>Նկարահանումը կազմակերպվում է հորիզոնական (16:9) ձևաչափով՝ կայքում, YouTube-ում, Facebook-ում և LinkedIn-ում կիրառելու հնարավորությամբ։ Կադրավորումը նախապես պլանավորվում է այնպես, որ ամբողջական հարցազրույցից հետագայում հնարավոր լինի ստանալ նաև ուղղահայաց (9:16) տեսանյութեր։</p>
<h2>Համագործակցությունը կարող է ներառել</h2>
<ul>
<li>Թեմայի և հարցաշարի նախապատրաստում</li>
<li>Լրագրողի կամ հաղորդավարի մասնակցություն</li>
<li>Նկարահանման կազմակերպում</li>
<li>Մասնագիտական ձայնագրություն և լուսավորություն</li>
<li>Ամբողջական հարցազրույցի մոնտաժ</li>
<li>Ենթագրերի պատրաստում</li>
<li>YouTube-ի և այլ հարթակների համար հրապարակման նյութեր</li>
<li>Հարցազրույցից առանձին թեմատիկ տեսանյութերի պատրաստում</li>
<li>Ուղղահայաց կարճ տեսանյութերի ստեղծում</li>
<li>Հարցազրույցի հիման վրա տեքստային հոդվածի մշակում</li>
</ul>
<p>Վերջնական նյութերի քանակը, ձևաչափերը և օգտագործման պայմանները որոշվում են համագործակցության շրջանակում։ Կարճ տեսանյութերի մոնտաժը կարող է լինել հավելյալ ծառայություն կամ ներառված համաձայնեցված առաջարկում։ Հաճախորդը կարող է նաև ինքնուրույն օգտագործել տրամադրված նյութը՝ պայմանագրով համաձայնեցված իրավունքների շրջանակում։</p>
<p>Բժշկական թեմաներով նյութերը հրապարակվում են մասնագետի հաստատումից հետո՝ պահպանելով պացիենտների գաղտնիության և համաձայնության պահանջները։</p>
<blockquote><p>I MUST Talks | Երբ մասնագիտական փորձը դառնում է հանրությանը հասանելի բովանդակություն։</p></blockquote>',
                    'ru' => '<h2>Ваш профессиональный опыт в формате полноценной видеоистории</h2>
<p>Не каждый специалист активен в социальных сетях. Но в каждой профессиональной сфере есть темы, глубокое и понятное обсуждение которых может быть полезно широкой аудитории.</p>
<p>I MUST Talks создан для специалистов, врачей, руководителей организаций и отраслевых экспертов, которые хотят рассказать о своих знаниях, опыте и профессиональных подходах.</p>
<h2>Основной формат</h2>
<p>Структурированное интервью длительностью около 30 минут на заранее выбранную профессиональную тему. Интервью ведёт журналист и ведущий, а тема, вопросы и логика беседы заранее согласовываются с участником.</p>
<p>Съёмка проходит в горизонтальном формате (16:9), чтобы видео можно было использовать на сайте, в YouTube, Facebook и LinkedIn. Кадр планируется заранее так, чтобы из полного интервью потом можно было получить и вертикальные (9:16) видео.</p>
<h2>Сотрудничество может включать</h2>
<ul>
<li>Подготовку темы и вопросов</li>
<li>Участие журналиста или ведущего</li>
<li>Организацию съёмки</li>
<li>Профессиональную запись звука и свет</li>
<li>Монтаж полного интервью</li>
<li>Подготовку субтитров</li>
<li>Материалы для публикации в YouTube и на других платформах</li>
<li>Отдельные тематические видео из интервью</li>
<li>Короткие вертикальные видео</li>
<li>Текстовую статью на основе интервью</li>
</ul>
<p>Окончательное количество материалов, форматы и условия использования определяются в рамках сотрудничества. Монтаж коротких видео может быть дополнительной услугой или входить в согласованное предложение. Клиент также может самостоятельно использовать предоставленные материалы в рамках прав, согласованных договором.</p>
<p>Материалы на медицинские темы публикуются после одобрения специалиста, с соблюдением требований конфиденциальности и согласия пациентов.</p>
<blockquote><p>I MUST Talks | Когда профессиональный опыт становится доступным для всех контентом.</p></blockquote>',
                    'en' => '<h2>Your professional experience, told as a complete video story</h2>
<p>Not every specialist is active on social media. But every profession has topics where an in-depth, clear conversation can be useful to a wide audience.</p>
<p>I MUST Talks is for specialists, doctors, business leaders and industry experts who want to share their knowledge, experience and professional approach.</p>
<h2>The core format</h2>
<p>A structured interview of about 30 minutes on a professional topic chosen in advance. The interview is led by a journalist and host, and the topic, questions and flow of the conversation are agreed with the guest beforehand.</p>
<p>We film in landscape (16:9) format for use on your website, YouTube, Facebook and LinkedIn. The framing is planned so that vertical (9:16) videos can also be cut from the full interview later.</p>
<h2>The collaboration can include</h2>
<ul>
<li>Topic and question preparation</li>
<li>A journalist or host</li>
<li>Organizing the shoot</li>
<li>Professional sound recording and lighting</li>
<li>Editing the full interview</li>
<li>Subtitles</li>
<li>Publishing materials for YouTube and other platforms</li>
<li>Separate topic videos cut from the interview</li>
<li>Short vertical videos</li>
<li>A written article based on the interview</li>
</ul>
<p>The final number of materials, formats and usage terms are agreed as part of the collaboration. Editing short videos can be an additional service or part of the agreed proposal. You can also use the materials yourself, within the rights agreed in the contract.</p>
<p>Medical content is published only after the specialist approves it, with patient privacy and consent requirements respected.</p>
<blockquote><p>I MUST Talks | When professional experience becomes content everyone can access.</p></blockquote>',
                ],
                'cta_label' => ['hy' => 'Քննարկել ձեր հարցազրույցը', 'ru' => 'Обсудить ваше интервью', 'en' => 'Discuss your interview'],
                'meta_title' => ['hy' => 'I MUST Talks | Մասնագիտական հարցազրույցներ', 'ru' => 'I MUST Talks | Профессиональные интервью', 'en' => 'I MUST Talks | Professional Interviews'],
                'meta_description' => ['hy' => 'Մոտ 30 րոպեանոց կառուցվածքային հարցազրույցներ մասնագետների, բժիշկների և ղեկավարների համար՝ հաղորդավարով, նկարահանմամբ, մոնտաժով և կարճ տեսանյութերով։', 'ru' => 'Структурированные интервью около 30 минут для специалистов, врачей и руководителей: с ведущим, съёмкой, монтажом и короткими видео.', 'en' => 'Structured 30-minute interviews for specialists, doctors and business leaders, with a host, filming, editing and short vertical videos.'],
            ],
            'pr-personal-branding' => [
                'discipline' => 'strategy',
                'name' => ['hy' => 'PR և անձնական բրենդինգ', 'ru' => 'PR и личный бренд', 'en' => 'PR & Personal Branding'],
                'summary' => [
                    'hy' => 'Օգնում ենք կազմակերպություններին և անհատ մասնագետներին կառուցել հետևողական հանրային հաղորդակցություն։ Կարող է ներառել դիրքավորում, մասնագիտական պատմությունների ներկայացում, հարցազրույցներ, փորձագիտական հոդվածներ, հաղորդակցման պլանավորում և հեղինակության զարգացման նախաձեռնություններ։',
                    'ru' => 'Помогаем компаниям и отдельным специалистам выстраивать последовательную публичную коммуникацию. Работа может включать позиционирование, профессиональные истории, интервью, экспертные статьи, планирование коммуникаций и инициативы по развитию репутации.',
                    'en' => 'We help organizations and individual professionals build consistent public communication. This can include positioning, telling professional stories, interviews, expert articles, communication planning and reputation-building initiatives.',
                ],
            ],
            'content-creation' => [
                'discipline' => 'content',
                'name' => ['hy' => 'Բովանդակության ստեղծում և կառավարում', 'ru' => 'Создание и управление контентом', 'en' => 'Content Creation & Management'],
                'summary' => [
                    'hy' => 'Պատրաստում ենք կայքերի, սոցիալական հարթակների, բլոգների, գովազդային արշավների և ներկայացուցչական նյութերի համար տեքստային, գրաֆիկական ու տեսաբովանդակություն։ Աշխատում ենք հայերեն, անգլերեն և ռուսերեն բովանդակության հետ՝ ըստ հարթակի առանձնահատկությունների և լսարանի։',
                    'ru' => 'Готовим тексты, графику и видео для сайтов, социальных платформ, блогов, рекламных кампаний и презентационных материалов. Работаем с контентом на армянском, английском и русском языках с учётом особенностей платформы и аудитории.',
                    'en' => 'We create written, graphic and video content for websites, social platforms, blogs, ad campaigns and presentation materials. We work with content in Armenian, English and Russian, adapted to each platform and audience.',
                ],
            ],
            'market-analysis' => [
                'discipline' => 'strategy',
                'name' => ['hy' => 'Շուկայական վերլուծություն և տվյալահեն մարքեթինգ', 'ru' => 'Анализ рынка и маркетинг на основе данных', 'en' => 'Market Analysis & Data-Driven Marketing'],
                'summary' => [
                    'hy' => 'Կատարում ենք մրցակիցների և շուկայի ուսումնասիրություններ, վերլուծում մարքեթինգային ցուցանիշներն ու հաճախորդների վարքագծի հասանելի տվյալները։ Դրանք օգտագործում ենք ռազմավարական որոշումների, գովազդի օպտիմալացման և հետագա գործողությունների պլանավորման համար։',
                    'ru' => 'Проводим исследования конкурентов и рынка, анализируем маркетинговые показатели и доступные данные о поведении клиентов. Используем их для стратегических решений, оптимизации рекламы и планирования дальнейших действий.',
                    'en' => 'We research competitors and markets and analyze marketing metrics and available customer behavior data. We use them for strategic decisions, ad optimization and planning next steps.',
                ],
            ],
            'automation-integrations' => [
                'discipline' => 'technology',
                'name' => ['hy' => 'Թվային ավտոմատացում և ինտեգրացիաներ', 'ru' => 'Цифровая автоматизация и интеграции', 'en' => 'Digital Automation & Integrations'],
                'summary' => [
                    'hy' => 'Մշակում և ներդնում ենք բիզնեսի գործընթացները պարզեցնող թվային լուծումներ։ Ըստ տեխնիկական հնարավորությունների՝ դրանք կարող են ներառել դիմումների հավաքագրում, տվյալների փոխանցում, հաղորդագրությունների և աշխատանքային գործընթացների ավտոմատացում ու տարբեր գործիքների փոխկապակցում։',
                    'ru' => 'Разрабатываем и внедряем цифровые решения, которые упрощают бизнес-процессы. В зависимости от технических возможностей это может быть сбор заявок, передача данных, автоматизация сообщений и рабочих процессов, а также связка разных инструментов.',
                    'en' => 'We design and implement digital solutions that simplify business processes. Depending on what is technically possible, they can include collecting inquiries, transferring data, automating messages and workflows, and connecting different tools.',
                ],
            ],
        ];
    }
}
