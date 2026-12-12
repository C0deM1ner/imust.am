<?php

namespace Database\Seeders;

use App\Nova\Services\NovaPage\Models\StaticPage;
use App\Providers\NovaServiceProvider;
use Database\Seeders\Concerns\CopiesSeedImages;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

/**
 * Seeds the Nova pages (App\Nova\Templates) with the site's launch content in hy, ru and en,
 * and copies their photos from database/seeders/images/site to the public disk for the file manager.
 *
 * Pages that already exist are left alone, so content edited in Nova is never overwritten.
 * To reseed one, delete its row from static_pages and run: php artisan db:seed --class=PageSeeder
 */
class PageSeeder extends Seeder
{
    use CopiesSeedImages;

    public function run(): void
    {
        foreach ($this->pages() as $name => $page) {
            if (StaticPage::where('name', $name)->exists()) {
                $this->command?->warn("  {$name} already exists, skipped.");

                continue;
            }

            StaticPage::create([
                'type' => 'route',
                'name' => $name,
                'title' => $page['title'],
                'is_indexable' => true,
                'meta_title' => $page['meta_title'],
                'meta_description' => $page['meta_description'],
                'attributes' => json_encode($page['attributes'] + [
                    'title' => $page['title'],
                    'is_indexable' => true,
                    'meta_title' => $page['meta_title'],
                    'meta_description' => $page['meta_description'],
                    'meta_keywords' => null,
                    'meta_image' => null,
                ], JSON_UNESCAPED_UNICODE),
            ]);

            Cache::forget("static_page_{$name}");
            $this->command?->info("  {$name} seeded.");
        }

        $missing = array_diff(array_keys(NovaServiceProvider::PAGES), array_keys($this->pages()));
        if ($missing) {
            $this->command?->warn('  No seed content for: '.implode(', ', $missing));
        }
    }

    /**
     * A Flexible field value: one group per item, in the format Whitecube\NovaFlexibleContent stores.
     */
    public function flexible(string $layout, array $items): array
    {
        return array_map(fn (array $attributes) => [
            'layout' => $layout,
            'key' => bin2hex(random_bytes(8)),
            'attributes' => $attributes,
        ], $items);
    }

    public function pages(): array
    {
        return [
            'home-page' => [
                'title' => ['hy' => 'Գլխավոր', 'ru' => 'Главная', 'en' => 'Home'],
                'meta_title' => ['hy' => 'I MUST | Մարքեթինգային գործակալություն Երևանում', 'ru' => 'I MUST | Маркетинговое агентство в Ереване', 'en' => 'I MUST | Marketing Agency in Yerevan'],
                'meta_description' => ['hy' => 'Մարքեթինգ, կայքերի ստեղծում, դիզայն, գովազդ և վիդեոարտադրություն մեկ թիմից։ I MUST-ը մարքեթինգային գործակալություն է Երևանում։', 'ru' => 'Маркетинг, разработка сайтов, дизайн, реклама и видеопроизводство от одной команды. I MUST, маркетинговое агентство в Ереване.', 'en' => 'Marketing, web development, design, advertising and video production from one team. I MUST is a marketing agency based in Yerevan, Armenia.'],
                'attributes' => [
                    'hero_subtitle' => ['hy' => 'Ռազմավարություն, տեխնոլոգիա և բովանդակություն։ Մեկ թիմ։', 'ru' => 'Стратегия, технологии и контент. Одна команда.', 'en' => 'Strategy, technology and content. One team.'],
                    'hero_lead' => ['hy' => 'Մենք միավորում ենք մարքեթինգի, ծրագրավորման, դիզայնի, գովազդի և վիդեոարտադրության ոլորտներում փորձ ունեցող մասնագետների՝ բիզնեսների համար փոխկապակցված թվային լուծումներ ստեղծելու նպատակով։', 'ru' => 'Мы объединяем опытных специалистов в маркетинге, разработке, дизайне, рекламе и видеопроизводстве, чтобы создавать для бизнеса цельные цифровые решения.', 'en' => 'We bring together experienced specialists in marketing, web development, design, advertising and video production to build connected digital experiences for businesses.'],
                    'team_title' => ['hy' => 'Աշխատում ենք ձեր նպատակների շուրջ', 'ru' => 'Работаем вокруг ваших целей', 'en' => 'We work around your goals'],
                    'team_lead' => ['hy' => 'Ձեր թվային ներկայության ստեղծումից մինչև դրա շարունակական զարգացում՝ մեր աշխատանքը կազմակերպում ենք ձեր բիզնեսի նպատակների շուրջ։', 'ru' => 'От создания вашего цифрового присутствия до его постоянного развития мы строим работу вокруг целей вашего бизнеса.', 'en' => 'From launching your digital presence to supporting its growth, we work around your goals, not just a list of services.'],
                    'team_roles' => $this->flexible('role', [
                        [
                            'discipline' => 'strategy',
                            'title' => ['hy' => 'Մարքեթինգ և ռազմավարություն', 'ru' => 'Маркетинг и стратегия', 'en' => 'Marketing and strategy'],
                            'text' => ['hy' => 'Ռազմավարություն, PR, SMM և թիրախային գովազդ։', 'ru' => 'Стратегия, PR, SMM и таргетированная реклама.', 'en' => 'Strategy, PR, social media and paid advertising.'],
                        ],
                        [
                            'discipline' => 'technology',
                            'title' => ['hy' => 'Կայքեր և տեխնոլոգիա', 'ru' => 'Сайты и технологии', 'en' => 'Websites and technology'],
                            'text' => ['hy' => 'Կայքեր, կառավարման համակարգեր, SEO և ավտոմատացում։', 'ru' => 'Сайты, системы управления, SEO и автоматизация.', 'en' => 'Websites, content management systems, SEO and automation.'],
                        ],
                        [
                            'discipline' => 'content',
                            'title' => ['hy' => 'Բովանդակություն և վիդեո', 'ru' => 'Контент и видео', 'en' => 'Content and video'],
                            'text' => ['hy' => 'Դիզայն, տեքստեր, ֆոտո և վիդեոարտադրություն։', 'ru' => 'Дизайн, тексты, фото- и видеопроизводство.', 'en' => 'Design, copywriting, photo and video production.'],
                        ],
                    ]),
                    'packages_title' => ['hy' => 'Համագործակցության երեք մոդել', 'ru' => 'Три модели сотрудничества', 'en' => 'Three ways to work with us'],
                    'studio_title' => ['hy' => 'I MUST Talks', 'ru' => 'I MUST Talks', 'en' => 'I MUST Talks'],
                    'studio_lead' => ['hy' => 'Ձեր մասնագիտական փորձը՝ ամբողջական տեսապատմության ձևաչափով։ Կառուցվածքային հարցազրույցներ մասնագետների, բժիշկների և ղեկավարների համար։', 'ru' => 'Ваш профессиональный опыт в формате полноценной видеоистории. Структурированные интервью для специалистов, врачей и руководителей.', 'en' => 'Your professional experience, told as a complete video story. Structured interviews for specialists, doctors and business leaders.'],
                    'studio_image' => $this->image('site/home-studio.webp'),
                    'studio_image_alt' => ['hy' => 'Ստուդիա՝ տեղադրված լույսերով', 'ru' => 'Студия с выставленным светом', 'en' => 'Studio with lighting set up'],
                    'blog_title' => ['hy' => 'Վերջին հոդվածները', 'ru' => 'Последние статьи', 'en' => 'Latest articles'],
                    'faq_title' => ['hy' => 'Հաճախ տրվող հարցեր', 'ru' => 'Частые вопросы', 'en' => 'Frequently asked questions'],
                    'faq_items' => $this->flexible('question', [
                        [
                            'question' => ['hy' => 'Ի՞նչ ծառայություններ է մատուցում I MUST-ը։', 'ru' => 'Какие услуги оказывает I MUST?', 'en' => 'What services does I MUST offer?'],
                            'answer' => ['hy' => 'Մարքեթինգային ռազմավարություն և շուկայի հետազոտություն, SEO, սոցիալական մեդիայի մարքեթինգ, թիրախային գովազդ, կայքերի ստեղծում, բրենդինգ և գրաֆիկական դիզայն, տպագրական դիզայն, ֆոտո և վիդեոարտադրություն, PR և անձնական բրենդինգ, բովանդակության ստեղծում և ավտոմատացում։ Ամբողջական ցանկը՝ նկարագրություններով, կգտնեք «Ծառայություններ» էջում։', 'ru' => 'Маркетинговая стратегия и исследование рынка, SEO, продвижение в соцсетях, таргетированная реклама, разработка сайтов, брендинг и графический дизайн, полиграфический дизайн, фото- и видеопроизводство, PR и личный бренд, создание контента и автоматизация. Полный список с описаниями есть на странице «Услуги».', 'en' => 'Marketing strategy and market research, SEO, social media marketing, paid advertising, web development, branding and graphic design, print design, photo and video production, PR and personal branding, content creation, and automation. You will find the full list with descriptions on the Services page.'],
                        ],
                        [
                            'question' => ['hy' => 'Որքա՞ն արժեն ձեր ծառայությունները։', 'ru' => 'Сколько стоят ваши услуги?', 'en' => 'How much do your services cost?'],
                            'answer' => ['hy' => 'Յուրաքանչյուր նախագծի արժեքը որոշվում է անհատապես։ Աշխատանքների կազմն ու արժեքը համաձայնեցնում ենք ձեր նպատակների և բիզնեսի կարիքների քննարկումից հետո։', 'ru' => 'Стоимость каждого проекта определяется индивидуально. Состав работ и цену мы согласуем после обсуждения ваших целей и потребностей бизнеса.', 'en' => 'Every project is priced individually. We agree on the scope of work and the price after discussing your goals and what your business needs.'],
                        ],
                        [
                            'question' => ['hy' => 'Համագործակցության ո՞ր մոդելն է ինձ համապատասխանում։', 'ru' => 'Какая модель сотрудничества мне подходит?', 'en' => 'Which collaboration model is right for me?'],
                            'answer' => ['hy' => 'I MUST Start-ը նախատեսված է այն բիզնեսների համար, որոնք ստեղծում կամ վերակառուցում են իրենց թվային ներկայությունը։ I MUST Grow-ը շարունակական մարքեթինգային աշխատանք է՝ կառուցված աճի նպատակների շուրջ։ I MUST Maintain-ն ապահովում է ձեր կայքի և թվային հարթակների կայուն ու արդիական աշխատանքը։ Եթե վստահ չեք, պատմեք մեզ ձեր բիզնեսի մասին, և մենք կառաջարկենք համապատասխան տարբերակը։', 'ru' => 'I MUST Start подходит бизнесу, который создаёт или перезапускает своё цифровое присутствие. I MUST Grow предназначен для постоянной маркетинговой работы вокруг целей роста. I MUST Maintain поддерживает стабильную и актуальную работу вашего сайта и цифровых платформ. Если вы не уверены, расскажите нам о своём бизнесе, и мы предложим подходящий вариант.', 'en' => 'I MUST Start suits businesses that are launching or rebuilding their digital presence. I MUST Grow is ongoing marketing work built around your growth goals. I MUST Maintain keeps your website and digital platforms stable and up to date. If you are not sure, tell us about your business and we will suggest the right option.'],
                        ],
                        [
                            'question' => ['hy' => 'Կարո՞ղ եմ պատվիրել միայն մեկ ծառայություն։', 'ru' => 'Можно ли заказать только одну услугу?', 'en' => 'Can I order a single service?'],
                            'answer' => ['hy' => 'Այո։ Յուրաքանչյուր ծառայություն հասանելի է նաև առանձին՝ համագործակցության մոդելներից դուրս։', 'ru' => 'Да. Каждая услуга доступна и отдельно, вне моделей сотрудничества.', 'en' => 'Yes. Every service is also available on its own, outside the collaboration models.'],
                        ],
                        [
                            'question' => ['hy' => 'Ինչպե՞ս է սկսվում աշխատանքը։', 'ru' => 'С чего начинается работа?', 'en' => 'How does the work begin?'],
                            'answer' => ['hy' => 'Սկզբում ծանոթանում ենք ձեր բիզնեսին՝ աշխատանքին, նպատակներին, հնարավորություններին և մարտահրավերներին։ Այնուհետև պատրաստում ենք առաջարկ՝ անհրաժեշտ ծառայություններով, աշխատանքների ծավալով, առաջնահերթություններով և ժամկետներով։ Համաձայնեցումից հետո համակարգում ենք մասնագետների աշխատանքը և իրականացնում նախագիծը, ապա գնահատում ենք արդյունքները և պլանավորում հաջորդ քայլերը։', 'ru' => 'Сначала мы знакомимся с вашим бизнесом: работой, целями, возможностями и задачами. Затем готовим предложение с нужными услугами, объёмом работ, приоритетами и сроками. После согласования мы координируем работу специалистов и реализуем проект, а затем оцениваем результаты и планируем следующие шаги.', 'en' => 'First we get to know your business: your work, goals, opportunities and challenges. Then we prepare a proposal with the services you need, the scope of work, priorities and terms. Once it is agreed, we coordinate the specialists and deliver the project, then evaluate the results and plan the next steps.'],
                        ],
                        [
                            'question' => ['hy' => 'Կարո՞ղ եմ ինքս կառավարել կայքի բովանդակությունը։', 'ru' => 'Смогу ли я сам управлять содержимым сайта?', 'en' => 'Can I manage my website content myself?'],
                            'answer' => ['hy' => 'Այո։ Կառավարման համակարգը մշակում ենք նախագծի պահանջներին համապատասխան, այնպես որ կայքը հանձնելուց հետո կարող եք ինքնուրույն խմբագրել համաձայնեցված էջերն ու բովանդակությունը՝ առանց ամեն փոփոխության համար ծրագրավորողի դիմելու։', 'ru' => 'Да. Мы строим систему управления под требования проекта, поэтому после сдачи сайта вы сможете сами редактировать согласованные страницы и материалы, не обращаясь к разработчику ради каждого изменения.', 'en' => 'Yes. We build the content management system around the project, so after handover you can edit the agreed pages and content on your own, without calling a developer for every change.'],
                        ],
                        [
                            'question' => ['hy' => 'Ստեղծո՞ւմ եք բազմալեզու կայքեր։', 'ru' => 'Делаете ли вы многоязычные сайты?', 'en' => 'Do you build multilingual websites?'],
                            'answer' => ['hy' => 'Այո։ Ստեղծում ենք մի քանի լեզվով կայքեր, օրինակ՝ հայերեն, ռուսերեն և անգլերեն, լեզուն փոխելու հնարավորությամբ և յուրաքանչյուր էջի առանձին տարբերակով՝ որոնողական համակարգերի համար։', 'ru' => 'Да. Мы создаём сайты на нескольких языках, например на армянском, русском и английском, с переключателем языков и отдельной версией каждой страницы для поисковых систем.', 'en' => 'Yes. We build websites in several languages, for example Armenian, Russian and English, with a language switcher and a separate version of each page for search engines.'],
                        ],
                        [
                            'question' => ['hy' => 'Ի՞նչ է I MUST Talks-ը։', 'ru' => 'Что такое I MUST Talks?', 'en' => 'What is I MUST Talks?'],
                            'answer' => ['hy' => 'Մոտ 30 րոպե տևողությամբ կառուցվածքային հարցազրույց մասնագետների, բժիշկների և ղեկավարների համար, որոնք ցանկանում են ներկայացնել իրենց փորձը։ Մենք նախապատրաստում ենք թեման և հարցաշարը, նկարահանում և մոնտաժում ենք հարցազրույցը, իսկ դրա հիման վրա կարող ենք պատրաստել նաև կարճ տեսանյութեր և հոդված։', 'ru' => 'Структурированное интервью продолжительностью около 30 минут для специалистов, врачей и руководителей, которые хотят рассказать о своём опыте. Мы готовим тему и вопросы, снимаем и монтируем интервью, а на его основе можем сделать короткие видео и статью.', 'en' => 'A structured interview of about 30 minutes for specialists, doctors and heads of organizations who want to share their expertise. We prepare the topic and questions, film and edit the interview, and can turn it into short videos and an article.'],
                        ],
                    ]),
                    'cta_title' => ['hy' => 'Պատմեք մեզ ձեր բիզնեսի մասին։', 'ru' => 'Расскажите нам о своём бизнесе.', 'en' => 'Tell us about your business.'],
                    'cta_lead' => ['hy' => 'Անկախ նրանից՝ ձեզ անհրաժեշտ է մեկ ծառայություն, թե ամբողջական մարքեթինգային համագործակցություն, մենք կօգնենք հասկանալ, թե որ լուծումներն են նպատակահարմար ձեր դեպքում։', 'ru' => 'Нужна ли вам одна услуга или полное маркетинговое сопровождение, мы поможем понять, какие решения подходят именно вам.', 'en' => 'Whether you need a single service or full marketing support, we will help you work out which solutions make sense for you.'],
                ],
            ],
            'about-page' => [
                'title' => ['hy' => 'Մեր մասին', 'ru' => 'О нас', 'en' => 'About'],
                'meta_title' => ['hy' => 'Մեր մասին. I MUST-ի թիմը և մոտեցումը', 'ru' => 'О компании I MUST: команда и подход', 'en' => 'About I MUST: Our Team and Approach'],
                'meta_description' => ['hy' => 'I MUST-ը Երևանում գործող մարքեթինգային գործակալություն է։ Ծանոթացեք մեր թիմին և աշխատանքի մոտեցմանը՝ բիզնեսի ուսումնասիրությունից մինչև արդյունք։', 'ru' => 'I MUST, маркетинговое агентство в Ереване. Познакомьтесь с нашей командой и подходом к работе: от изучения бизнеса до результата.', 'en' => 'I MUST is a marketing agency based in Yerevan. Meet our team and see how we work, from understanding your business to delivering results.'],
                'attributes' => [
                    'hero_eyebrow' => ['hy' => 'Մարքեթինգային գործակալություն Երևանում', 'ru' => 'Маркетинговое агентство в Ереване', 'en' => 'Marketing agency in Yerevan'],
                    'hero_title' => ['hy' => 'Մեր մասին', 'ru' => 'О нас', 'en' => 'About us'],
                    'hero_lead' => ['hy' => 'I MUST-ը Երևանում գործող մարքեթինգային գործակալություն է, որը մեկ թիմում համախմբում է մարքեթինգային ռազմավարության, հանրային կապերի, ծրագրավորման, դիզայնի, թվային գովազդի, բովանդակության ստեղծման, ֆոտո և վիդեոարտադրության ու ավտոմատացման ոլորտներում փորձ ունեցող մասնագետների։', 'ru' => 'Агентство I MUST работает в Ереване и объединяет в одной команде специалистов с опытом в маркетинговой стратегии, связях с общественностью, разработке, дизайне, цифровой рекламе, создании контента, фото- и видеопроизводстве и автоматизации.', 'en' => 'I MUST is a marketing agency based in Yerevan. We bring together specialists experienced in marketing strategy, public relations, web development, design, digital advertising, content creation, photo and video production, and automation in one team.'],
                    'hero_image' => $this->image('site/about-hero.webp'),
                    'hero_image_alt' => ['hy' => 'I MUST թիմը գրասենյակում', 'ru' => 'Команда I MUST в офисе', 'en' => 'The I MUST team at the office'],
                    'equation_terms' => ['hy' => "Ռազմավարություն\nՏեխնոլոգիա\nԲովանդակություն", 'ru' => "Стратегия\nТехнологии\nКонтент", 'en' => "Strategy\nTechnology\nContent"],
                    'structure_title' => ['hy' => 'Մեր մոտեցումը', 'ru' => 'Наш подход', 'en' => 'Our approach'],
                    'structure_lead' => [
                        'hy' => "Մենք կարևորում ենք բիզնեսի առանձնահատկությունները հասկանալը, խնդիրները ճիշտ ձևակերպելը և դրանց համար գործնական լուծումներ գտնելը։ Այդ պատճառով մեր աշխատանքը սկսում ենք ձեր գործունեությանը, պատմությանը, թիմին, ծառայություններին ու զարգացման նպատակներին ծանոթանալուց։ Այնուհետև մշակում ենք համապատասխան ռազմավարություն և կազմակերպում անհրաժեշտ մասնագետների փոխկապակցված աշխատանքը։\nՄեր թիմը կարող է ներգրավվել ինչպես առանձին նախագծերում, այնպես էլ բիզնեսի թվային ներկայության ստեղծման, զարգացման և շարունակական սպասարկման աշխատանքներում։ Ըստ նախագծի կարիքների համագործակցում ենք նաև այլ ոլորտային մասնագետների հետ։",
                        'ru' => "Для нас важно понять особенности бизнеса, правильно сформулировать задачи и найти для них практические решения. Поэтому мы начинаем со знакомства с вашей деятельностью, историей, командой, услугами и целями развития. Затем разрабатываем подходящую стратегию и организуем слаженную работу нужных специалистов.\nНаша команда может подключиться как к отдельному проекту, так и к созданию, развитию и постоянной поддержке цифрового присутствия бизнеса. В зависимости от задач проекта мы также сотрудничаем со специалистами из других сфер.",
                        'en' => "We focus on understanding what makes a business unique, defining its challenges correctly and finding practical solutions to them. That is why we start by learning about your work, history, team, services and growth goals. Then we develop a suitable strategy and coordinate the specialists the project needs.\nOur team can join a single project or take on creating, developing and maintaining a business's entire digital presence. Depending on the project, we also work with specialists from other fields.",
                    ],
                    'structure_roles' => $this->flexible('role', [
                        [
                            'title' => ['hy' => 'Ռազմավարություն և հաղորդակցություն', 'ru' => 'Стратегия и коммуникации', 'en' => 'Strategy and communication'],
                            'text' => ['hy' => 'Մարքեթինգային ռազմավարություն, հանրային կապեր, թվային գովազդ և վերլուծություն։', 'ru' => 'Маркетинговая стратегия, связи с общественностью, цифровая реклама и аналитика.', 'en' => 'Marketing strategy, public relations, digital advertising and analytics.'],
                        ],
                        [
                            'title' => ['hy' => 'Տեխնոլոգիա', 'ru' => 'Технологии', 'en' => 'Technology'],
                            'text' => ['hy' => 'Կայքեր, կառավարման համակարգեր, SEO և ավտոմատացում։', 'ru' => 'Сайты, системы управления, SEO и автоматизация.', 'en' => 'Websites, content management systems, SEO and automation.'],
                        ],
                        [
                            'title' => ['hy' => 'Բովանդակություն', 'ru' => 'Контент', 'en' => 'Content'],
                            'text' => ['hy' => 'Դիզայն, տեքստեր, ֆոտո և վիդեոարտադրություն։', 'ru' => 'Дизайн, тексты, фото- и видеопроизводство.', 'en' => 'Design, copywriting, photo and video production.'],
                        ],
                    ]),
                    'why_title' => ['hy' => 'Ինչո՞ւ I MUST։', 'ru' => 'Почему I MUST?', 'en' => 'Why I MUST?'],
                    'why_text' => ['hy' => 'Մենք հավատում ենք, որ յուրաքանչյուր հաջողված բիզնեսի հիմքում կա այն ներքին վճռականությունը, որը ստիպում է շարժվել առաջ, չհանձնվել ու հասնել ակնկալվող վերջնարդյունքին։ I MUST-ը հենց այդ մտածողության արտահայտությունն է։ Մենք այստեղ ենք՝ ձեր բիզնեսի այդ վճռականության հուսալի թիկունքը դառնալու համար։', 'ru' => 'Мы верим, что в основе каждого успешного бизнеса лежит внутренняя решимость, которая заставляет двигаться вперёд, не сдаваться и добиваться желаемого результата. I MUST и есть выражение этого мышления. Мы здесь, чтобы стать надёжной опорой для этой решимости вашего бизнеса.', 'en' => 'We believe every successful business is built on an inner determination that keeps it moving forward, refusing to give up until it reaches the result it set out to achieve. I MUST is an expression of that mindset. We are here to be a reliable source of support for that determination in your business.'],
                    'founders_eyebrow' => ['hy' => 'Թիմ', 'ru' => 'Команда', 'en' => 'Team'],
                    'founders_title' => ['hy' => 'Մեր թիմը', 'ru' => 'Наша команда', 'en' => 'Our team'],
                    'founders_lead' => ['hy' => 'Յուրաքանչյուր նախագծում աշխատում են դրան անհրաժեշտ մասնագետները։ SEO-ն թիմի ընդհանուր կարողությունն է՝ այն ներառված է կայքերի, բովանդակության և գովազդի վրա մեր աշխատանքում։', 'ru' => 'В каждом проекте работают нужные ему специалисты. SEO является общей компетенцией команды и заложено в нашу работу над сайтами, контентом и рекламой.', 'en' => 'Each project brings together the specialists it needs. SEO is a shared capability across the team, built into our work on websites, content and advertising.'],
                    'network_title' => ['hy' => 'Համագործակցություն արտաքին մասնագետների հետ', 'ru' => 'Работа с внешними специалистами', 'en' => 'Working with external specialists'],
                    'network_lead' => ['hy' => 'Մշտական թիմից բացի, ըստ նախագծի կարիքների, համագործակցում ենք նաև այլ ոլորտային մասնագետների հետ։ Նրանք ներգրավվում են կոնկրետ նախագծերում, իսկ աշխատանքը համակարգում է I MUST-ի թիմը։', 'ru' => 'Помимо постоянной команды, при необходимости мы привлекаем специалистов из других сфер. Они подключаются к конкретным проектам, а работу координирует команда I MUST.', 'en' => 'Beyond our permanent team, we work with specialists from other fields when a project calls for it. They join specific projects, while the I MUST team coordinates the work.'],
                    'network_people' => [],
                    'projects_title' => ['hy' => 'Իրականացված նախագծեր', 'ru' => 'Реализованные проекты', 'en' => 'Selected projects'],
                    'projects_lead' => ['hy' => 'Մեր աշխատանքներից մի քանիսը։', 'ru' => 'Некоторые из наших работ.', 'en' => 'Some of our recent work.'],
                    'cta_title' => ['hy' => 'Ցանկանու՞մ եք քննարկել ձեր նախագիծը', 'ru' => 'Хотите обсудить ваш проект?', 'en' => 'Want to discuss your project?'],
                ],
            ],
            'services-page' => [
                'title' => ['hy' => 'Ծառայություններ', 'ru' => 'Услуги', 'en' => 'Services'],
                'meta_title' => ['hy' => 'Մարքեթինգային և թվային ծառայություններ', 'ru' => 'Маркетинговые и цифровые услуги', 'en' => 'Marketing and Digital Services'],
                'meta_description' => ['hy' => 'Կայքեր, SEO, SMM, գովազդ, բրենդինգ, ֆոտո և վիդեոարտադրություն։ Համագործակցության մոդելներ՝ I MUST Start, Grow և Maintain, կամ առանձին ծառայություններ։', 'ru' => 'Сайты, SEO, SMM, реклама, брендинг, фото и видео. Модели сотрудничества I MUST Start, Grow и Maintain или отдельные услуги.', 'en' => 'Websites, SEO, social media, advertising, branding, photo and video. Work with us through I MUST Start, Grow and Maintain, or choose individual services.'],
                'attributes' => [
                    'hero_eyebrow' => ['hy' => 'Ծառայություններ', 'ru' => 'Услуги', 'en' => 'Services'],
                    'hero_title' => ['hy' => 'Մարքեթինգային և թվային լուծումներ ձեր բիզնեսի համար', 'ru' => 'Маркетинговые и цифровые решения для вашего бизнеса', 'en' => 'Marketing and digital solutions for your business'],
                    'hero_lead' => ['hy' => 'Յուրաքանչյուր բիզնես ունի իր առանձնահատկությունները, նպատակներն ու զարգացման փուլը։', 'ru' => 'У каждого бизнеса свои особенности, цели и этап развития.', 'en' => 'Every business has its own character, goals and stage of growth.'],
                    'hero_image' => $this->image('site/services-hero.webp'),
                    'intro_text' => ['hy' => 'I MUST-ում մենք չենք սահմանափակում համագործակցությունը նախապես որոշված ծառայությունների ցանկով։ Նախ ուսումնասիրում ենք ձեր բիզնեսը, հասկանում խնդիրներն ու նպատակները, ապա առաջարկում դրանց համապատասխան լուծումներ։ Մեր թիմը միավորում է մարքեթինգային ռազմավարությունը, ծրագրավորումը, դիզայնը, բովանդակության ստեղծումը, գովազդը և վերլուծությունը՝ ապահովելով փոխկապակցված աշխատանք մեկ նախագծի շրջանակում։', 'ru' => 'В I MUST мы не ограничиваем сотрудничество заранее заданным списком услуг. Сначала изучаем ваш бизнес, разбираемся в задачах и целях, а затем предлагаем подходящие решения. Наша команда объединяет маркетинговую стратегию, разработку, дизайн, создание контента, рекламу и аналитику, чтобы все части проекта работали вместе.', 'en' => 'At I MUST, we do not limit our work to a predefined list of services. First we study your business and understand its challenges and goals, then we propose solutions that fit them. Our team brings together marketing strategy, development, design, content creation, advertising and analytics, so every part of a project works together.'],
                    'packages_title' => ['hy' => 'Համագործակցության մոդելներ', 'ru' => 'Модели сотрудничества', 'en' => 'Ways to work together'],
                    'packages_lead' => ['hy' => 'Երեք ճկուն ձևաչափ՝ բիզնեսի զարգացման տարբեր փուլերի համար։ Յուրաքանչյուր ծառայություն հասանելի է նաև առանձին։', 'ru' => 'Три гибких формата для разных этапов развития бизнеса. Каждая услуга доступна и отдельно.', 'en' => 'Three flexible formats for different stages of a business. Every service is also available on its own.'],
                    'start_label' => ['hy' => 'Ստեղծում', 'ru' => 'Создание', 'en' => 'Build'],
                    'start_summary' => ['hy' => 'Ձեր բիզնեսի թվային ներկայության կառուցում՝ ամուր հիմքերից։', 'ru' => 'Цифровое присутствие вашего бизнеса на прочном фундаменте.', 'en' => 'Building your business\'s digital presence on solid foundations.'],
                    'start_description' => ['hy' => 'Նոր բիզնեսի մեկնարկը կամ գործող բրենդի վերաներկայացումը պահանջում է ոչ միայն գեղեցիկ դիզայն, այլև ճիշտ կառուցվածք և հստակ հաղորդակցություն։ I MUST Start-ի շրջանակում ուսումնասիրում ենք ձեր գործունեությունը, առանձնացնում մրցակցային առավելությունները և ստեղծում զարգացման նպատակներին համապատասխան թվային հիմք։', 'ru' => 'Запуск нового бизнеса или перезапуск существующего бренда требует не только красивого дизайна, но и правильной структуры и ясной коммуникации. В рамках I MUST Start мы изучаем вашу деятельность, выделяем конкурентные преимущества и создаём цифровую основу, соответствующую целям развития.', 'en' => 'Launching a new business or reintroducing an existing brand takes more than attractive design. It needs the right structure and clear communication. With I MUST Start, we study your business, identify its competitive advantages and build a digital foundation that matches your growth goals.'],
                    'start_groups' => $this->flexible('group', [
                        [
                            'title' => ['hy' => 'Ըստ նախագծի կարիքների կարող է ներառել՝', 'ru' => 'В зависимости от проекта может включать:', 'en' => 'Depending on the project, this may include:'],
                            'features' => [
                                'hy' => "Բիզնեսի և մրցակցային միջավայրի ուսումնասիրություն\nԲրենդի դիրքավորում և հաղորդակցման ռազմավարություն\nԱնվանում և վիզուալ ինքնություն\nԿայքի ստեղծում\nԿառավարման համակարգ\nԿայքի բովանդակություն և SEO հիմք\nՍոցիալական էջերի կարգավորում\nGoogle Business Profile\nՄեկնարկային ֆոտո, վիդեո և տեքստային նյութեր\nՎերլուծական գործիքներ",
                                'ru' => "Исследование бизнеса и конкурентной среды\nПозиционирование бренда и стратегия коммуникации\nНейминг и визуальная идентичность\nСоздание сайта\nСистема управления\nКонтент сайта и основы SEO\nНастройка страниц в соцсетях\nGoogle Business Profile\nСтартовые фото, видео и тексты\nИнструменты аналитики",
                                'en' => "Business and competitor research\nBrand positioning and communication strategy\nNaming and visual identity\nWebsite development\nContent management system\nWebsite content and SEO foundations\nSocial media page setup\nGoogle Business Profile\nLaunch photo, video and written content\nAnalytics tools",
                            ],
                        ],
                    ]),
                    'start_note' => ['hy' => 'Ծառայությունների վերջնական կազմը որոշվում է նախագծի քննարկման ընթացքում։', 'ru' => 'Окончательный состав услуг определяется при обсуждении проекта.', 'en' => 'The final set of services is agreed when we discuss the project.'],
                    'start_cta' => ['hy' => 'Քննարկել ձեր նախագիծը', 'ru' => 'Обсудить ваш проект', 'en' => 'Discuss your project'],
                    'grow_label' => ['hy' => 'Աճ', 'ru' => 'Рост', 'en' => 'Growth'],
                    'grow_summary' => ['hy' => 'Մարքեթինգային շարունակական աշխատանք՝ ձեր բիզնեսի զարգացման նպատակների շուրջ։', 'ru' => 'Постоянная маркетинговая работа вокруг целей развития вашего бизнеса.', 'en' => 'Ongoing marketing work built around your growth goals.'],
                    'grow_description' => ['hy' => 'Թվային ներկայություն ունենալը կարևոր սկիզբ է։ Դրան հաջորդում է լսարանի հետ հետևողական հաղորդակցությունը, նոր հաճախորդների ներգրավումը և արդեն գործող գործիքների զարգացումը։ I MUST Grow-ի շրջանակում ուսումնասիրում ենք բիզնեսի ընթացիկ վիճակը, սահմանում առաջնահերթությունները և կազմակերպում մարքեթինգային շարունակական աշխատանքը։', 'ru' => 'Цифровое присутствие лишь важное начало. Дальше нужны последовательная коммуникация с аудиторией, привлечение новых клиентов и развитие уже работающих инструментов. В рамках I MUST Grow мы изучаем текущее состояние бизнеса, определяем приоритеты и организуем постоянную маркетинговую работу.', 'en' => 'Having a digital presence is an important start. What follows is consistent communication with your audience, attracting new customers and developing the tools already in place. With I MUST Grow, we assess where your business stands today, set priorities and organize ongoing marketing work.'],
                    'grow_groups' => $this->flexible('group', [
                        [
                            'title' => ['hy' => 'Ըստ համագործակցության նպատակների կարող է ներառել՝', 'ru' => 'В зависимости от целей сотрудничества может включать:', 'en' => 'Depending on your goals, this may include:'],
                            'features' => [
                                'hy' => "Մարքեթինգային ռազմավարություն\nSMM\nՏեքստային, գրաֆիկական, ֆոտո և վիդեոբովանդակություն\nMeta Ads\nSEO ռազմավարություն և բովանդակություն\nԿայքի թարմացում\nGoogle Business Profile-ի կառավարում\nՄասնագետների ներկայացուցչական բովանդակություն\nՎերլուծություն, օպտիմալացում և հաշվետվություններ",
                                'ru' => "Маркетинговая стратегия\nSMM\nТексты, графика, фото и видео\nMeta Ads\nSEO-стратегия и контент\nОбновление сайта\nВедение Google Business Profile\nКонтент, представляющий ваших специалистов\nАналитика, оптимизация и отчёты",
                                'en' => "Marketing strategy\nSocial media marketing\nWritten, graphic, photo and video content\nMeta Ads\nSEO strategy and content\nWebsite updates\nGoogle Business Profile management\nContent that presents your specialists\nAnalytics, optimization and reporting",
                            ],
                        ],
                    ]),
                    'grow_note' => ['hy' => 'Աշխատանքների ծավալն ու պարբերականությունը սահմանվում են համագործակցության սկզբում։', 'ru' => 'Объём и периодичность работ определяются в начале сотрудничества.', 'en' => 'The scope and frequency of work are set at the start of the collaboration.'],
                    'grow_cta' => ['hy' => 'Քննարկել զարգացման նպատակները', 'ru' => 'Обсудить цели развития', 'en' => 'Discuss your growth goals'],
                    'maintain_label' => ['hy' => 'Սպասարկում', 'ru' => 'Поддержка', 'en' => 'Maintenance'],
                    'maintain_summary' => ['hy' => 'Ձեր թվային հարթակների կայուն աշխատանքի և արդիականության պահպանում։', 'ru' => 'Стабильная работа и актуальность ваших цифровых платформ.', 'en' => 'Keeping your digital platforms stable and up to date.'],
                    'maintain_description' => ['hy' => 'Կայքի կամ թվային հարթակի ստեղծումը աշխատանքի ավարտը չէ։ Ժամանակի ընթացքում անհրաժեշտ է թարմացնել բովանդակությունը, վերահսկել տեխնիկական աշխատանքը, կատարել փոփոխություններ և ապահովել հարթակների համապատասխանությունը բիզնեսի ընթացիկ պահանջներին։ I MUST Maintain-ը նախատեսված է կազմակերպությունների համար, որոնք ցանկանում են պատվիրակել այդ աշխատանքները մասնագիտական թիմին։', 'ru' => 'Создание сайта или цифровой платформы не завершает работу. Со временем нужно обновлять контент, следить за технической стороной, вносить изменения и поддерживать соответствие платформ текущим задачам бизнеса. I MUST Maintain подходит компаниям, которые хотят доверить эту работу профессиональной команде.', 'en' => 'Launching a website or digital platform is not the end of the work. Over time, content needs updating, technical performance needs monitoring, changes need to be made and the platforms need to keep up with your business. I MUST Maintain is for organizations that want to hand this work to a professional team.'],
                    'maintain_groups' => $this->flexible('group', [
                        [
                            'title' => ['hy' => 'Ըստ սպասարկվող հարթակների կարող է ներառել՝', 'ru' => 'В зависимости от платформ может включать:', 'en' => 'Depending on the platforms, this may include:'],
                            'features' => [
                                'hy' => "Տեխնիկական սպասարկում\nԾրագրային թարմացումներ և սխալների շտկում\nՊահուստավորման ու մոնիթորինգի կազմակերպում\nԲովանդակային փոփոխություններ\nՆոր էջեր և բաժիններ\nSEO տեխնիկական վերահսկում\nՍահմանված ծավալով սոցհարթակների սպասարկում\nGoogle Business Profile-ի տվյալների թարմացում\nԻնտեգրացիաների սպասարկում",
                                'ru' => "Техническое обслуживание\nОбновления ПО и исправление ошибок\nРезервное копирование и мониторинг\nИзменения контента\nНовые страницы и разделы\nТехнический контроль SEO\nВедение соцсетей в согласованном объёме\nОбновление данных в Google Business Profile\nПоддержка интеграций",
                                'en' => "Technical maintenance\nSoftware updates and bug fixes\nBackups and monitoring\nContent changes\nNew pages and sections\nTechnical SEO monitoring\nSocial media support within an agreed scope\nGoogle Business Profile updates\nIntegration support",
                            ],
                        ],
                    ]),
                    'maintain_note' => ['hy' => 'Սպասարկման պայմանները որոշվում են՝ հաշվի առնելով հարթակների առանձնահատկությունները, տեխնիկական կառուցվածքը և աշխատանքների ծավալը։', 'ru' => 'Условия поддержки зависят от особенностей платформ, их технической структуры и объёма работ.', 'en' => 'Maintenance terms depend on the platforms, their technical setup and the volume of work.'],
                    'maintain_cta' => ['hy' => 'Քննարկել սպասարկման պայմանները', 'ru' => 'Обсудить условия поддержки', 'en' => 'Discuss maintenance terms'],
                    'catalogue_title' => ['hy' => 'Առանձին ծառայություններ', 'ru' => 'Отдельные услуги', 'en' => 'Individual services'],
                    'catalogue_lead' => ['hy' => 'Յուրաքանչյուր ծառայության բաղադրիչները որոշվում են ըստ նախագծի։', 'ru' => 'Состав каждой услуги зависит от проекта.', 'en' => 'The components of each service depend on the project.'],
                    'premium_title' => ['hy' => 'Ամբողջական մարքեթինգային սպասարկում', 'ru' => 'Комплексное маркетинговое сопровождение', 'en' => 'Full-service marketing'],
                    'premium_tagline' => ['hy' => 'Մեկ ռազմավարություն։ Փոխկապակցված աշխատանք։ Միասնական մասնագիտական թիմ։', 'ru' => 'Одна стратегия. Слаженная работа. Единая команда профессионалов.', 'en' => 'One strategy. Connected work. One professional team.'],
                    'premium_text' => ['hy' => 'Այս համագործակցությունը նախատեսված է կազմակերպությունների համար, որոնք ցանկանում են իրենց թվային ներկայության և մարքեթինգային հաղորդակցության հիմնական աշխատանքները վստահել մեկ թիմի։ Այն կարող է ընդգրկել ամբողջ ճանապարհը՝ բրենդի դիրքավորումից և թվային հարթակների զարգացումից մինչև բովանդակության արտադրություն, գովազդային արշավներ, որոնողական օպտիմալացում և արդյունքների վերլուծություն։', 'ru' => 'Этот формат подходит компаниям, которые хотят доверить основную работу над цифровым присутствием и маркетинговыми коммуникациями одной команде. Он может охватывать весь путь: от позиционирования бренда и развития цифровых платформ до производства контента, рекламных кампаний, поисковой оптимизации и анализа результатов.', 'en' => 'This engagement is for organizations that want to entrust the core work on their digital presence and marketing communication to one team. It can cover the whole journey, from brand positioning and digital platform development to content production, advertising campaigns, search optimization and results analysis.'],
                    'premium_note' => ['hy' => 'Համագործակցության իրական կազմը, պատասխանատվության շրջանակն ու աշխատանքի ծավալը համաձայնեցվում են կազմակերպության կարիքների ուսումնասիրությունից հետո։', 'ru' => 'Реальный состав, зона ответственности и объём работ согласуются после изучения потребностей компании.', 'en' => 'The actual scope, responsibilities and volume of work are agreed after we study the organization\'s needs.'],
                    'premium_cta' => ['hy' => 'Քննարկել ամբողջական համագործակցությունը', 'ru' => 'Обсудить комплексное сотрудничество', 'en' => 'Discuss full-service collaboration'],
                    'process_title' => ['hy' => 'Ինչպե՞ս ենք աշխատում', 'ru' => 'Как мы работаем', 'en' => 'How we work'],
                    'process_steps' => $this->flexible('step', [
                        [
                            'title' => ['hy' => 'Ծանոթանում ենք ձեր բիզնեսին', 'ru' => 'Знакомимся с вашим бизнесом', 'en' => 'We get to know your business'],
                            'text' => ['hy' => 'Ուսումնասիրում ենք գործունեությունը, նպատակները, առկա հնարավորություններն ու խնդիրները։', 'ru' => 'Изучаем деятельность, цели, имеющиеся возможности и проблемы.', 'en' => 'We study your work, goals, opportunities and challenges.'],
                        ],
                        [
                            'title' => ['hy' => 'Մշակում ենք առաջարկը', 'ru' => 'Готовим предложение', 'en' => 'We prepare a proposal'],
                            'text' => ['hy' => 'Սահմանում ենք անհրաժեշտ ծառայությունները, աշխատանքների ծավալը, առաջնահերթությունները և պայմանները։', 'ru' => 'Определяем нужные услуги, объём работ, приоритеты и условия.', 'en' => 'We define the services you need, the scope of work, priorities and terms.'],
                        ],
                        [
                            'title' => ['hy' => 'Իրականացնում ենք նախագիծը', 'ru' => 'Реализуем проект', 'en' => 'We deliver the project'],
                            'text' => ['hy' => 'Համակարգում ենք տարբեր մասնագետների աշխատանքը։', 'ru' => 'Координируем работу разных специалистов.', 'en' => 'We coordinate the work of the specialists involved.'],
                        ],
                        [
                            'title' => ['hy' => 'Գնահատում ենք և զարգացնում', 'ru' => 'Оцениваем и развиваем', 'en' => 'We evaluate and improve'],
                            'text' => ['hy' => 'Ըստ համագործակցության բնույթի՝ վերլուծում ենք արդյունքները, կատարում փոփոխություններ և քննարկում զարգացման հաջորդ հնարավորությունները։', 'ru' => 'В зависимости от формата сотрудничества анализируем результаты, вносим изменения и обсуждаем следующие возможности развития.', 'en' => 'Depending on the collaboration, we analyze results, make changes and discuss the next opportunities for growth.'],
                        ],
                    ]),
                    'help_title' => ['hy' => 'Պատմեք մեզ ձեր բիզնեսի մասին։', 'ru' => 'Расскажите нам о своём бизнесе.', 'en' => 'Tell us about your business.'],
                    'help_lead' => ['hy' => 'Անկախ նրանից՝ ձեզ անհրաժեշտ է մեկ ծառայություն, թե ամբողջական մարքեթինգային համագործակցություն, մենք կօգնենք հասկանալ, թե որ լուծումներն են նպատակահարմար ձեր դեպքում։', 'ru' => 'Нужна ли вам одна услуга или полное маркетинговое сопровождение, мы поможем понять, какие решения подходят именно вам.', 'en' => 'Whether you need a single service or full marketing support, we will help you work out which solutions make sense for you.'],
                    'help_cta' => ['hy' => 'Կապ հաստատել I MUST-ի հետ', 'ru' => 'Связаться с I MUST', 'en' => 'Get in touch with I MUST'],
                ],
            ],
            'portfolio-page' => [
                'title' => ['hy' => 'Պորտֆոլիո', 'ru' => 'Портфолио', 'en' => 'Portfolio'],
                'meta_title' => ['hy' => 'Պորտֆոլիո. իրականացված նախագծեր', 'ru' => 'Портфолио: реализованные проекты', 'en' => 'Portfolio: Selected Projects'],
                'meta_description' => ['hy' => 'I MUST թիմի իրականացված նախագծերը՝ կայքեր, մարքեթինգ, դիզայն և վիդեո, խնդրի, լուծումների և արդյունքների նկարագրությամբ։', 'ru' => 'Реализованные проекты команды I MUST: сайты, маркетинг, дизайн и видео, с описанием задачи, решений и результатов.', 'en' => 'Projects delivered by the I MUST team: websites, marketing, design and video, with the challenge, the solution and the results.'],
                'attributes' => [
                    'hero_eyebrow' => ['hy' => 'Պորտֆոլիո', 'ru' => 'Портфолио', 'en' => 'Portfolio'],
                    'hero_title' => ['hy' => 'Աշխատանքներ մեր հաճախորդների համար', 'ru' => 'Работы для наших клиентов', 'en' => 'Work we have done for our clients'],
                    'hero_lead' => ['hy' => 'Ընտրեք ծառայությունը և տեսեք համապատասխան նախագծերը։', 'ru' => 'Выберите услугу, чтобы увидеть проекты по ней.', 'en' => 'Pick a service to see the projects behind it.'],
                    'cta_title' => ['hy' => 'Ցանկանու՞մ եք քննարկել ձեր նախագիծը', 'ru' => 'Хотите обсудить ваш проект?', 'en' => 'Want to discuss your project?'],
                    'cta_lead' => ['hy' => 'Պատմեք ձեր նախագծի մասին, և մենք կառաջարկենք համապատասխան լուծումներ։', 'ru' => 'Расскажите о своём проекте, и мы предложим подходящие решения.', 'en' => 'Tell us about your project and we will suggest the solutions that fit.'],
                ],
            ],
            'blog-page' => [
                'title' => ['hy' => 'Բլոգ', 'ru' => 'Блог', 'en' => 'Blog'],
                'meta_title' => ['hy' => 'Բլոգ. մարքեթինգ, կայքեր և թվային ներկայություն', 'ru' => 'Блог о маркетинге, сайтах и цифровом присутствии', 'en' => 'Blog: Marketing, Websites and Digital Presence'],
                'meta_description' => ['hy' => 'I MUST թիմի հոդվածներ մարքեթինգի, կայքերի, SEO-ի և բիզնեսի թվային ներկայության մասին։', 'ru' => 'Статьи команды I MUST о маркетинге, сайтах, SEO и цифровом присутствии бизнеса.', 'en' => 'Articles from the I MUST team on marketing, websites, SEO and building a business\'s digital presence.'],
                'attributes' => [
                    'hero_eyebrow' => ['hy' => 'Բլոգ', 'ru' => 'Блог', 'en' => 'Blog'],
                    'hero_title' => ['hy' => 'Նշումներ թիմից', 'ru' => 'Заметки команды', 'en' => 'Notes from the team'],
                    'hero_lead' => ['hy' => 'Գործնական նյութեր մարքեթինգի, կայքերի և թվային ներկայության մասին՝ այդ աշխատանքն անող մարդկանցից։', 'ru' => 'Практические материалы о маркетинге, сайтах и цифровом присутствии от людей, которые делают эту работу.', 'en' => 'Practical articles on marketing, websites and digital presence, from the people who do the work.'],
                    'cta_title' => ['hy' => 'Պատմեք մեզ ձեր բիզնեսի մասին։', 'ru' => 'Расскажите нам о своём бизнесе.', 'en' => 'Tell us about your business.'],
                    'cta_lead' => ['hy' => 'Մենք կօգնենք հասկանալ, թե որ լուծումներն են նպատակահարմար ձեր դեպքում։', 'ru' => 'Мы поможем понять, какие решения подходят именно вам.', 'en' => 'We will help you work out which solutions make sense for you.'],
                ],
            ],
            'contact-page' => [
                'title' => ['hy' => 'Կապվել մեզ հետ', 'ru' => 'Связаться', 'en' => 'Contact us'],
                'meta_title' => ['hy' => 'Կապ. հասցե և հեռախոս', 'ru' => 'Контакты: адрес и телефон', 'en' => 'Contact Us: Address and Phone'],
                'meta_description' => ['hy' => 'Կապվեք I MUST-ի հետ՝ 033 322362։ Գրասենյակը՝ ք. Երևան, Ավան, Քուչակ թաղամաս 48։ Պատմեք ձեր նախագծի մասին։', 'ru' => 'Свяжитесь с I MUST: 033 322362. Офис: г. Ереван, Аван, квартал Кучак 48. Расскажите о своём проекте.', 'en' => 'Contact I MUST on 033 322362. Office: 48 Kuchak District, Avan, Yerevan. Tell us about your project.'],
                'attributes' => [
                    'hero_title' => ['hy' => 'Եկեք խոսենք ձեր բիզնեսի մասին։', 'ru' => 'Давайте поговорим о вашем бизнесе.', 'en' => 'Let\'s talk about your business.'],
                    'hero_lead' => ['hy' => 'Այցելեք մեր գրասենյակ Ավանում կամ գրեք մեզ։', 'ru' => 'Приходите в наш офис в Аване или напишите нам.', 'en' => 'Visit our office in Avan or send us a message.'],
                    'office_image' => $this->image('site/contact-office.webp'),
                    'office_image_alt' => ['hy' => 'I MUST-ի գրասենյակի մուտքը', 'ru' => 'Вход в офис I MUST', 'en' => 'The I MUST office entrance'],
                    'office_lines' => ['hy' => "Առաջին հարկ\nԱռանձին մուտք\nԲակ", 'ru' => "Первый этаж\nОтдельный вход\nДвор", 'en' => "First floor\nSeparate entrance\nYard"],
                ],
            ],
        ];
    }
}
