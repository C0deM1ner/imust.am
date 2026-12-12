<?php

namespace Database\Seeders;

use App\Models\Post;
use Database\Seeders\Concerns\CopiesSeedImages;
use Illuminate\Database\Seeder;

/**
 * Seeds the blog posts in hy, ru and en, as drafts unless a post sets is_active.
 * Existing posts (matched by slug) are left alone, so edits made in Nova are never overwritten.
 */
class BlogSeeder extends Seeder
{
    use CopiesSeedImages;

    public function run(): void
    {
        foreach ($this->posts() as $slug => $data) {
            if (Post::withoutGlobalScopes()->where('slug', $slug)->exists()) {
                $this->command?->warn("  {$slug} already exists, skipped.");

                continue;
            }

            Post::create(['slug' => $slug] + $data + ['is_active' => false]);
        }
    }

    // The MVP sample articles, moved to draft at launch.
    public const SAMPLES = ['reels-that-sell', 'google-business-profile', 'trilingual-website'];

    protected function posts(): array
    {
        return [
            ...$this->launchArticles(),
            'reels-that-sell' => [
                'published_at' => '2026-10-03',
                'category' => ['hy' => 'Վիդեո', 'ru' => 'Видео', 'en' => 'Video'],
                'title' => ['hy' => 'Վաճառող ռիլսեր. ինչ ենք պլանավորում նկարահանումից առաջ', 'ru' => 'Рилсы, которые продают: что мы планируем до начала съёмки', 'en' => 'Reels that sell: what we plan before we press record'],
                'excerpt' => ['hy' => 'Լավ կարճ վիդեոն սկսվում է նկարահանումից շատ առաջ։ Պարզ պլանն օգնում է յուրաքանչյուր ռիլսին կենտրոնանալ մեկ ուղերձի և մեկ գործողության վրա։', 'ru' => 'Хорошее короткое видео начинается задолго до съёмки. Простой план помогает каждому рилсу держаться одной идеи и одного действия.', 'en' => 'Good short videos start long before the shoot. A simple plan keeps every reel focused on one message and one action.'],
                'cover' => $this->image('blog/reels.webp', 'posts'),
                'body' => ['hy' => "<p>Ռիլսն ունի ընդամենը մի քանի վայրկյան ուշադրություն գրավելու համար։ Կթերթեն վիդեոն, թե դրանից հետո կգրեն ձեզ, սովորաբար որոշվում է պլանավորման, ոչ թե մոնտաժի փուլում։</p>\n<h2>Մեկ ռիլս, մեկ ուղերձ</h2>\n<p>Որոշեք, թե ինչ պետք է հիշի դիտողը և ինչ անի հետո։ Եթե ռիլսը փորձում է ասել երեք բան, ոչ մեկը հստակ չի ասում։</p>\n<h2>Մեր ստուգաթերթիկը նկարահանումից առաջ</h2>\n<ul><li>Կեռիկը՝ ինչ է կատարվում առաջին վայրկյանին</li><li>Ապացույցը՝ ապրանքը, արդյունքը կամ դրա հետևում կանգնած մարդը</li><li>Գործողությունը՝ որտեղ սեղմել, զանգել կամ գալ</li><li>Ձևաչափը՝ ուղղահայաց, ենթագրերով, ձայնը՝ ըստ ցանկության</li></ul>\n<h2>Կանոնավորությունն ավելի կարևոր է, քան կատարելությունը</h2>\n<p>Ձեր բրենդի ոճով կանոնավոր վիդեոներն ավելի շատ վստահություն են ներշնչում, քան տարեկան մեկ թանկ նկարահանումը։ Այդ պատճառով վիդեոյի նկարահանումն ու մոնտաժն ամեն ամիս ներառված են I MUST Grow-ում։</p>", 'ru' => "<p>У рилса есть несколько секунд, чтобы привлечь внимание. Пролистают видео или после него напишут, обычно решается на этапе планирования, а не монтажа.</p>\n<h2>Один рилс, одна мысль</h2>\n<p>Решите, что зритель должен запомнить и что сделать дальше. Если рилс пытается сказать три вещи, он не говорит ясно ни одной.</p>\n<h2>Наш чек-лист перед съёмкой</h2>\n<ul><li>Крючок: что происходит в первую секунду</li><li>Доказательство: продукт, результат или человек за ним</li><li>Действие: куда нажать, позвонить или прийти</li><li>Формат: вертикально, с субтитрами, звук по желанию</li></ul>\n<h2>Регулярность важнее идеальности</h2>\n<p>Регулярные видео в стиле вашего бренда вызывают больше доверия, чем одна дорогая съёмка в год. Поэтому съёмка и монтаж видео каждый месяц входят в I MUST Grow.</p>", 'en' => "<p>A reel has a few seconds to earn attention. Whether a video is scrolled past or brings in messages is usually decided at the planning stage, not in editing.</p>\n<h2>One reel, one message</h2>\n<p>Decide what a viewer should remember and what they should do next. If a reel tries to say three things, it says none of them clearly.</p>\n<h2>Our pre-shoot checklist</h2>\n<ul><li>The hook: what happens in the first second</li><li>The proof: the product, the result or the person behind it</li><li>The action: what to tap, call or visit</li><li>The format: vertical, captions on, sound optional</li></ul>\n<h2>Consistency beats perfection</h2>\n<p>Regular videos that look like your brand build more trust than one expensive production a year. That is why video shooting and editing are part of I MUST Grow every month.</p>"],
            ],
            'google-business-profile' => [
                'published_at' => '2026-09-26',
                'category' => ['hy' => 'Տեղային որոնում', 'ru' => 'Локальный поиск', 'en' => 'Local search'],
                'title' => ['hy' => 'Կարգավորեք ձեր Google Business պրոֆիլը մեկ օրում', 'ru' => 'Настройте профиль Google Business за один день', 'en' => 'Set up your Google Business Profile in an afternoon'],
                'excerpt' => ['hy' => 'Ամբողջական պրոֆիլն օգնում է ձեզ գտնել Google Maps-ում և տեղային որոնման մեջ։ Ահա այն քայլերը, որոնք անցնում ենք յուրաքանչյուր հաճախորդի հետ։', 'ru' => 'Заполненный профиль помогает найти вас в Google Maps и в локальном поиске. Вот шаги, которые мы проходим с каждым клиентом.', 'en' => 'A complete profile helps people find you on Google Maps and in local search. These are the steps we follow for every client.'],
                'cover' => $this->image('blog/maps.webp', 'posts'),
                'body' => ['hy' => "<p>Երբ մարդը մոտակայքում բիզնես է փնտրում, Google-ը հաճախ ցույց է տալիս քարտեզ մի քանի պրոֆիլներով՝ դեռ կայքերից առաջ։ Ամբողջական և ճշգրիտ պրոֆիլը տեղում տեսանելի դառնալու ամենաարագ ճանապարհներից մեկն է։</p>\n<h2>Ամենակարևորը</h2>\n<ul><li>Ընտրեք այն կատեգորիան, որը լավագույնս է նկարագրում ձեր հիմնական ծառայությունը</li><li>Նշեք ճշգրիտ հասցեն, աշխատանքային ժամերը և հեռախոսահամարը</li><li>Վերբեռնեք ձեր վայրի, թիմի և աշխատանքների իրական լուսանկարներ</li><li>Գրեք կարճ նկարագրություն՝ պարզ լեզվով</li></ul>\n<h2>Պահեք պրոֆիլը կենդանի</h2>\n<p>Կանոնավոր թարմացվող պրոֆիլները վստահություն են ներշնչում։ Հրապարակեք նորություններ, պատասխանեք յուրաքանչյուր կարծիքի և թարմացրեք ժամերը տոն օրերին։</p>\n<blockquote><p>Պրոֆիլը, որը պատասխանում է հարցերին դեռ հաճախորդի զանգից առաջ, խնայում է երկուսիդ ժամանակը։</p></blockquote>\n<p>Google Business պրոֆիլի կարգավորումը ներառված է I MUST Start-ում՝ Facebook-ի, Instagram-ի, LinkedIn-ի և YouTube-ի հետ միասին։</p>", 'ru' => "<p>Когда человек ищет компанию поблизости, Google часто показывает карту с несколькими профилями ещё до сайтов. Полный и точный профиль один из самых быстрых способов стать заметным в своём районе.</p>\n<h2>Самое важное</h2>\n<ul><li>Выберите категорию, которая лучше всего описывает основную услугу</li><li>Укажите точный адрес, часы работы и номер телефона</li><li>Загрузите настоящие фото места, команды и работ</li><li>Напишите короткое описание простым языком</li></ul>\n<h2>Поддерживайте профиль живым</h2>\n<p>Регулярно обновляемые профили вызывают доверие. Публикуйте новости, отвечайте на каждый отзыв и меняйте часы работы в праздники.</p>\n<blockquote><p>Профиль, который отвечает на вопросы ещё до звонка клиента, экономит время вам обоим.</p></blockquote>\n<p>Настройка профиля Google Business входит в I MUST Start вместе с Facebook, Instagram, LinkedIn и YouTube.</p>", 'en' => "<p>When someone searches for a business nearby, Google often shows a map with a few profiles before any website. A complete, accurate profile is one of the fastest ways to become visible locally.</p>\n<h2>The essentials</h2>\n<ul><li>Choose the category that best describes your main service</li><li>Add your exact address, working hours and phone number</li><li>Upload real photos of your place, your team and your work</li><li>Write a short description in plain language</li></ul>\n<h2>Keep it alive</h2>\n<p>Profiles that are updated regularly look trustworthy. Post news, answer every review and update your hours on holidays.</p>\n<blockquote><p>A profile that answers questions before a customer calls saves time for both of you.</p></blockquote>\n<p>Google Business Profile setup is included in I MUST Start, together with Facebook, Instagram, LinkedIn and YouTube.</p>"],
            ],
            'trilingual-website' => [
                'published_at' => '2026-09-12',
                'category' => ['hy' => 'Կայքեր', 'ru' => 'Сайты', 'en' => 'Websites'],
                'title' => ['hy' => 'Ինչու ձեր կայքը պետք է խոսի հայերեն, ռուսերեն և անգլերեն', 'ru' => 'Почему ваш сайт должен говорить на армянском, русском и английском', 'en' => 'Why your website should speak Armenian, Russian and English'],
                'excerpt' => ['hy' => 'Ձեր հաճախորդները որոնում են մեկից ավելի լեզվով։ Պատմում ենք, թե ինչպես է եռալեզու կայքն օգնում նրանց գտնել ձեզ և վստահել ձեզ։', 'ru' => 'Ваши клиенты ищут больше чем на одном языке. Рассказываем, как трёхъязычный сайт помогает им найти вас и вам доверять.', 'en' => 'Your customers search in more than one language. Here is how a trilingual site helps them find you and trust you.'],
                'cover' => $this->image('blog/languages.webp', 'posts'),
                'body' => ['hy' => "<p>Հայաստանում մարդիկ հազվադեպ են որոնում միայն մեկ լեզվով։ Հաճախորդը կարող է ձեզ գտնել հայերենով, կարդալ կարծիքները ռուսերենով և համեմատել գները անգլերենով։ Եթե կայքը պատասխանում է դրանցից միայն մեկով, լսարանի մի մասը հեռանում է՝ առանց որևէ բառ կարդալու։</p>\n<h2>Որոնողական համակարգերը յուրաքանչյուր լեզու ինդեքսավորում են առանձին</h2>\n<p>Էջի յուրաքանչյուր լեզվային տարբերակ որոնման արդյունքներում հայտնվելու առանձին հնարավորություն է։ Ճիշտ կառուցված եռալեզու կայքը Google-ին ցույց է տալիս, թե որ էջը որ լեզվին է պատկանում, և յուրաքանչյուր այցելու հայտնվում է իրեն հասկանալի տարբերակում։</p>\n<h2>Միայն թարգմանությունը բավարար չէ</h2>\n<p>Լավ բազմալեզու բովանդակությունը հարմարեցվում է, ոչ թե պատճենվում բառ առ բառ։ Վերնագրերը, օրինակները և գործողության կոչերը պետք է բնական հնչեն յուրաքանչյուր լսարանի համար։</p>\n<ul><li>Գրեք հիմնական ուղերձը յուրաքանչյուր լեզվով, ոչ միայն թարգմանեք այն</li><li>Գները, կոնտակտները և աշխատանքային ժամերը պետք է նույնը լինեն բոլոր տարբերակներում</li><li>Այցելուն պետք է կարողանա փոխել լեզուն՝ առանց կորցնելու էջը, որում գտնվում է</li></ul>\n<h2>Որտեղից սկսել</h2>\n<p>Սկսեք ամենաշատ այցելվող էջերից՝ գլխավոր, ծառայություններ և կապ։ Մնացածն ավելացրեք բովանդակության աճին զուգընթաց։ Եռալեզու կայքը ներառված է յուրաքանչյուր I MUST Start փաթեթում։</p>", 'ru' => "<p>В Армении люди редко ищут только на одном языке. Клиент может найти вас на армянском, читать отзывы на русском и сравнивать цены на английском. Если сайт отвечает только на одном из них, часть аудитории уходит, не прочитав ни слова.</p>\n<h2>Поисковики индексируют каждый язык отдельно</h2>\n<p>Каждая языковая версия страницы это отдельный шанс попасть в результаты поиска. Правильно сделанный трёхъязычный сайт сообщает Google, какая страница относится к какому языку, и каждый посетитель попадает на понятную ему версию.</p>\n<h2>Одного перевода недостаточно</h2>\n<p>Хороший многоязычный контент адаптируют, а не копируют слово в слово. Заголовки, примеры и призывы к действию должны звучать естественно для каждой аудитории.</p>\n<ul><li>Пишите главное сообщение на каждом языке, а не только переводите его</li><li>Цены, контакты и часы работы должны совпадать во всех версиях</li><li>Посетитель должен переключать язык, не теряя страницу, на которой находится</li></ul>\n<h2>С чего начать</h2>\n<p>Начните со страниц, которые посещают чаще всего: главная, услуги и контакты. Остальное добавляйте по мере роста контента. Трёхъязычный сайт входит в каждый пакет I MUST Start.</p>", 'en' => "<p>In Armenia, people rarely search in just one language. A customer might look you up in Armenian, read reviews in Russian and compare prices in English. If your website answers in only one of them, part of your audience leaves before they read a word.</p>\n<h2>Search engines index each language separately</h2>\n<p>Every language version of a page is a separate chance to appear in search results. A properly built trilingual site tells Google which page belongs to which language, so each visitor lands on the version they understand.</p>\n<h2>Translation is not enough</h2>\n<p>Good multilingual content is adapted, not copied word for word. Headlines, examples and calls to action should sound natural to each audience.</p>\n<ul><li>Write the main message in each language, do not only translate it</li><li>Keep prices, contacts and opening hours identical everywhere</li><li>Let visitors switch language without losing the page they are on</li></ul>\n<h2>Where to start</h2>\n<p>Start with the pages people visit most: home, services and contact. Add the rest as your content grows. A trilingual website is part of every I MUST Start package.</p>"],
            ],
        ];
    }

    // TODO: add the approved covers (article 2 has an existing visual) in Nova before publishing.
    protected function launchArticles(): array
    {
        $author = ['hy' => 'I MUST թիմ', 'ru' => 'Команда I MUST', 'en' => 'I MUST team'];
        $category = ['hy' => 'Կայքեր', 'ru' => 'Сайты', 'en' => 'Websites'];

        return [
            'why-social-media-pages-are-not-enough' => [
                'is_active' => true,
                'published_at' => '2026-12-12',
                'category' => $category,
                'author' => $author,
                'title' => ['hy' => 'Ինչո՞ւ բիզնեսին միայն սոցիալական էջերը բավարար չեն', 'ru' => 'Почему бизнесу недостаточно только страниц в соцсетях', 'en' => 'Why social media pages alone are not enough for a business'],
                'excerpt' => ['hy' => 'Սոցիալական մեդիան կարևոր գործիք է, բայց արդյո՞ք այն բավարար է բիզնեսի ամբողջական թվային ներկայության համար։ Ահա մի քանի պատճառ, թե ինչու է սեփական կայքը կարևոր։', 'ru' => 'Соцсети остаются важным инструментом, но достаточно ли их для полноценного цифрового присутствия бизнеса? Вот несколько причин, почему собственный сайт важен.', 'en' => 'Social media is an important tool, but is it enough for a complete digital presence? Here are a few reasons why your own website matters.'],
                'cover' => $this->image('blog/storefront.webp', 'posts'),
                'cover_alt' => ['hy' => 'Խանութի ճակատ, որի ցուցափեղկերը հեռախոսի էկրաններ են', 'ru' => 'Витрина магазина, где витринами служат экраны телефонов', 'en' => 'A storefront with phone screens as its shop windows'],
                'body' => [
                    'hy' => '<p>💻 Շատ հաճախ նոր բիզնես սկսելիս առաջին միտքը լինում է հետևյալը. «Բացենք Instagram-ի ու Facebook-ի էջեր, և մեր թվային ներկայությունը պատրաստ է»։</p>
<p>Սոցիալական մեդիան իսկապես կարևոր գործիք է բրենդի ճանաչելիության բարձրացման, լսարանի հետ հաղորդակցության, գովազդի և հաճախորդների ներգրավման համար։</p>
<p>Բայց արդյո՞ք միայն սոցիալական էջերը բավարար են բիզնեսի ամբողջական թվային ներկայության համար։</p>
<p>Ահա մի քանի պատճառ, թե ինչու է սեփական կայքը կարևոր։</p>
<h2>🛡️ Անկախություն և վերահսկողություն</h2>
<p>Սոցիալական հարթակներն ունեն իրենց կանոնները, ալգորիթմները և սահմանափակումները։ Իսկ սեփական դոմեյնով կայքը ձեր բիզնեսի պաշտոնական թվային հասցեն է, որի բովանդակությունն ու կառուցվածքը շատ ավելի մեծ չափով վերահսկում եք ինքներդ։</p>
<p>Սա չի նշանակում հրաժարվել սոցիալական ցանցերից։ Ընդհակառակը, դրանց համատեղ կիրառումը թույլ է տալիս ունենալ ավելի ամբողջական թվային ներկայություն։</p>
<h2>⭐ Վստահություն և առաջին տպավորություն</h2>
<p>Պատկերացրեք, որ առաջին անգամ լսել եք որևէ ընկերության մասին և ցանկանում եք ավելի մանրամասն ծանոթանալ նրա գործունեությանը։</p>
<p>Պաշտոնական կայքը կարող է մեկ տեղում ներկայացնել կազմակերպության պատմությունը, թիմը, ծառայությունները, իրականացված նախագծերը և կապի միջոցները։</p>
<p>Երբ այդ ամենը հստակ ու հասանելի է, հաճախորդի համար շատ ավելի հեշտ է հասկանալ՝ ում հետ է պատրաստվում համագործակցել։</p>
<h2>💡 Տեղեկատվության համակարգված ներկայացում</h2>
<p>Սոցիալական էջերում հրապարակումները ժամանակի ընթացքում կորչում են լրահոսում։</p>
<p>Կայքում հնարավոր է ստեղծել ծառայությունների առանձին էջեր, պորտֆոլիո, գնացուցակ, հաճախ տրվող հարցերի բաժին, առցանց գրանցման կամ պատվերի համակարգ։</p>
<p>Այսինքն՝ հաճախորդը կարող է ինքնուրույն գտնել իրեն անհրաժեշտ տեղեկատվությունն ու կատարել հաջորդ քայլը։</p>
<h2>📊 Վերլուծություն և զարգացում</h2>
<p>Ճիշտ կարգավորված վերլուծական գործիքների միջոցով հնարավոր է հասկանալ, թե որ էջերն են հետաքրքրում այցելուներին, ինչպես են նրանք գտնում կայքը և ինչ գործողություններ են կատարում։</p>
<p>Այդ տվյալներն օգնում են ոչ միայն գնահատել մարքեթինգի արդյունավետությունը, այլև բարելավել հենց կայքը։</p>
<h2>🔎 Հասանելիություն որոնողական համակարգերում</h2>
<p>Որոնման համար օպտիմալացված կայքը կարող է օգնել բիզնեսին հասանելի դառնալ այն մարդկանց, որոնք արդեն փնտրում են համապատասխան ծառայություն կամ տեղեկատվություն։</p>
<p>Իհարկե, միայն կայք ունենալը բավարար չէ։ Դրա համար անհրաժեշտ են ճիշտ կառուցվածք, որակյալ բովանդակություն և հետևողական <a href="/services/seo">SEO աշխատանք</a>։</p>
<blockquote><p>🏢 Սոցիալական էջերը ձեր բիզնեսի հաղորդակցության ակտիվ հարթակներն են, իսկ կայքը՝ պաշտոնական թվային կենտրոնը։</p></blockquote>
<p>Լավ արդյունքի համար դրանք պետք է ոչ թե մրցակցեն, այլ լրացնեն միմյանց։</p>
<p>Եթե պատրաստվում եք <a href="/services/web-development">ստեղծել կամ վերակառուցել ձեր բիզնեսի կայքը</a>, կարող ենք միասին քննարկել, թե ինչ կառուցվածք և հնարավորություններ են անհրաժեշտ հենց ձեր գործունեության համար։</p>',
                    'ru' => '<p>💻 Очень часто, открывая новый бизнес, первым делом думают так: «Откроем страницы в Instagram и Facebook, и наше цифровое присутствие готово».</p>
<p>Социальные сети действительно важный инструмент для повышения узнаваемости бренда, общения с аудиторией, рекламы и привлечения клиентов.</p>
<p>Но достаточно ли одних страниц в соцсетях для полноценного цифрового присутствия бизнеса?</p>
<p>Вот несколько причин, почему собственный сайт важен.</p>
<h2>🛡️ Независимость и контроль</h2>
<p>У социальных платформ свои правила, алгоритмы и ограничения. А сайт на собственном домене является официальным цифровым адресом вашего бизнеса, и его содержание и структуру вы контролируете в гораздо большей степени.</p>
<p>Это не значит, что нужно отказаться от соцсетей. Наоборот, их совместное использование даёт более полное цифровое присутствие.</p>
<h2>⭐ Доверие и первое впечатление</h2>
<p>Представьте, что вы впервые услышали о компании и хотите подробнее узнать о её деятельности.</p>
<p>Официальный сайт может в одном месте представить историю организации, команду, услуги, реализованные проекты и контакты.</p>
<p>Когда всё это понятно и доступно, клиенту гораздо проще понять, с кем он собирается сотрудничать.</p>
<h2>💡 Информация в одной системе</h2>
<p>В соцсетях публикации со временем теряются в ленте.</p>
<p>На сайте можно создать отдельные страницы услуг, портфолио, прайс-лист, раздел частых вопросов, систему онлайн-записи или заказа.</p>
<p>То есть клиент может сам найти нужную информацию и сделать следующий шаг.</p>
<h2>📊 Аналитика и развитие</h2>
<p>С помощью правильно настроенных инструментов аналитики можно понять, какие страницы интересуют посетителей, как они находят сайт и какие действия совершают.</p>
<p>Эти данные помогают не только оценить эффективность маркетинга, но и улучшить сам сайт.</p>
<h2>🔎 Видимость в поисковых системах</h2>
<p>Сайт, оптимизированный для поиска, помогает бизнесу стать заметным для людей, которые уже ищут подходящую услугу или информацию.</p>
<p>Конечно, одного наличия сайта недостаточно. Для этого нужны правильная структура, качественный контент и последовательная <a href="/ru/services/seo">работа над SEO</a>.</p>
<blockquote><p>🏢 Страницы в соцсетях служат активными площадками общения вашего бизнеса, а сайт является его официальным цифровым центром.</p></blockquote>
<p>Для хорошего результата они должны не конкурировать, а дополнять друг друга.</p>
<p>Если вы планируете <a href="/ru/services/web-development">создать или обновить сайт своего бизнеса</a>, мы можем вместе обсудить, какая структура и какие возможности нужны именно вашей деятельности.</p>',
                    'en' => '<p>💻 Very often, when people start a new business, the first thought is: "Let\'s open Instagram and Facebook pages, and our digital presence is ready."</p>
<p>Social media really is an important tool for building brand awareness, communicating with your audience, advertising and attracting customers.</p>
<p>But are social media pages alone enough for a complete digital presence?</p>
<p>Here are a few reasons why having your own website matters.</p>
<h2>🛡️ Independence and control</h2>
<p>Social platforms have their own rules, algorithms and restrictions. A website on your own domain, on the other hand, is your business\'s official digital address, and you control its content and structure to a much greater extent.</p>
<p>This does not mean giving up social media. On the contrary, using both together gives you a more complete digital presence.</p>
<h2>⭐ Trust and first impressions</h2>
<p>Imagine you have just heard about a company for the first time and want to learn more about what it does.</p>
<p>An official website can present the organization\'s history, team, services, completed projects and contact details in one place.</p>
<p>When all of this is clear and easy to find, it is much easier for a customer to understand who they are about to work with.</p>
<h2>💡 Information that stays organized</h2>
<p>On social media, posts get lost in the feed over time.</p>
<p>On a website, you can create separate service pages, a portfolio, a price list, an FAQ section, and an online booking or ordering system.</p>
<p>In other words, customers can find the information they need on their own and take the next step.</p>
<h2>📊 Analytics and improvement</h2>
<p>With properly configured analytics tools, you can see which pages interest visitors, how they find the website and what actions they take.</p>
<p>This data helps not only to measure the effectiveness of your marketing but also to improve the website itself.</p>
<h2>🔎 Visibility in search engines</h2>
<p>A website optimized for search can help your business reach people who are already looking for a relevant service or information.</p>
<p>Of course, simply having a website is not enough. It takes the right structure, quality content and consistent <a href="/en/services/seo">SEO work</a>.</p>
<blockquote><p>🏢 Social media pages are your business\'s active communication channels, and your website is its official digital hub.</p></blockquote>
<p>For the best results, they should not compete but complement each other.</p>
<p>If you are planning to <a href="/en/services/web-development">create or rebuild your business website</a>, we can discuss together what structure and features your business needs.</p>',
                ],
            ],
            'a-website-is-your-heavy-artillery' => [
                'is_active' => true,
                'published_at' => '2026-12-12',
                'category' => $category,
                'author' => $author,
                'title' => ['hy' => 'Կայքը՝ բիզնեսի ծանր հրետանի', 'ru' => 'Сайт как тяжёлая артиллерия бизнеса', 'en' => 'A website is your business\'s heavy artillery'],
                'excerpt' => ['hy' => 'Եթե բիզնեսը տարիներով հաջողությամբ գործում է առանց կայքի, ինչո՞ւ է այն այսօր անհրաժեշտ։ Պաշտոնական կայքը պաշտպանում է բրենդը և դառնում զարգացման հզոր գործիք։', 'ru' => 'Если бизнес годами успешно работает без сайта, зачем он нужен сейчас? Официальный сайт защищает бренд и становится мощным инструментом развития.', 'en' => 'If your business has done well for years without a website, why does it need one now? An official website protects your brand and becomes a powerful tool for growth.'],
                'cover' => $this->image('blog/website-security.webp', 'posts'),
                'cover_alt' => ['hy' => 'Վահան և կողպեք կայքի առջև', 'ru' => 'Щит и замок перед сайтом', 'en' => 'A shield and a padlock in front of a website'],
                'body' => [
                    'hy' => '<p>«Մենք արդեն երկար տարիներ շուկայում ենք, հաճախորդները մեզ ճանաչում են, գործը գնում է. ի՞նչ կարիք կա կայք ունենալու»։ 💬</p>
<p>Եթե ձեր բիզնեսը գործում է 5, 10 կամ ավելի տարի, սա շատ բնական մոտեցում է թվում։ Դուք արդեն ապացուցել եք ձեր որակը և ունեք հավատարիմ լսարան։ Բայց եկեք նայենք իրականությանը թվային անվտանգության աչքերով։ 🛡️</p>
<p>Պատկերացրեք՝ ունեք երաժշտական գործիքների վաճառքի հայտնի խանութ 🎸, որը 10 տարում կառուցել է անբասիր հեղինակություն։</p>
<p>Քանի որ դուք դեռ չեք գրանցել ձեր բրենդին համապատասխան պաշտոնական դոմեյնը (.am), մի օր խարդախները կարող են գրանցել այն 🌐, ստեղծել ձեր խանութի անունից գործող կայք, տեղադրել ձեր ապրանքատեսականին, միացնել առցանց վճարային համակարգ ու առաքման ծառայության իմիտացիա։ 🚨</p>
<p>Օգտագործելով ձեր՝ տարիներով ստեղծած վստահությունը՝ նրանք կարող են գումար շորթել ձեր հաճախորդներից։ 💸</p>
<p>Մինչև դուք իրավական դաշտում կսկսեք պարզաբանումներն ու խնդրի կարգավորումը ⚖️, կարող են տուժել բազմաթիվ մարդիկ, իսկ ձեր բիզնեսի հեղինակությունը ծանր հարված կստանա։</p>
<p>Այնինչ, սեփական դոմեյնի ժամանակին գրանցումը կարող էր կանխել հենց այդ հասցեի գրանցումն ուրիշի կողմից, իսկ պաշտոնական կայքը կօգներ հաճախորդներին ճանաչել բիզնեսի իրական թվային հասցեն։ 🔒</p>
<p>Իհարկե, սա չի նշանակում, թե սեփական դոմեյն ունենալը լիովին ապահովագրում է բրենդը խարդախություններից։ Կեղծ կայքեր կարող են ստեղծվել նաև նմանատիպ այլ հասցեներով։ Սակայն պաշտոնական թվային ներկայությունն օգնում է հաճախորդներին ճանաչել ձեր բիզնեսի իրական հասցեն և նվազեցնում որոշակի ռիսկեր։</p>
<h2>Թվային աշխարհում կայքը բիզնեսի «ծանր հրետանին» է։ 🎯</h2>
<p>Եթե այն ձեր ձեռքում է, կրակում է ձեր բիզնեսի օգտին՝ բերելով բարիքներ։ Իսկ եթե ձեր պաշտոնական թվային ներկայությունը դեռ չեք ձևավորել, միշտ առկա է ռիսկ, որ այդ բացը կարող են օգտագործել նաև ձեր դեմ։ ⚠️</p>
<p>Այնուամենայնիվ, հաճախորդների կիբերանվտանգության ապահովումն այս գործիքի միայն պաշտպանական կողմն է։ Պաշտոնական կայքը հզոր գործիք է զարգացման համար։ 🚀</p>
<h2>✅ Ամուր վստահություն խոշոր գործընկերների մոտ</h2>
<p>Լուրջ կազմակերպությունները, միջազգային գործընկերներն ու մեծ նախագծերը համագործակցություն սկսելուց առաջ հաճախ ուսումնասիրում են ընկերության պաշտոնական ռեսուրսը։ Լավ մշակված կայքը ներկայացնում է ձեր մասշտաբն ու հուսալիությունը։</p>
<h2>✅ Ձեր պատմությունն ու արժեքները մեկ տեղում</h2>
<p>Տարիների աշխատանքը, իրականացված խոշոր նախագծերը, հաճախորդների կարծիքներն ու սերտիֆիկատները չեն կարող ամբողջությամբ տեղավորվել սոցցանցերի արագ թարմացվող լրահոսում։ Կայքում դրանք ձևավորում են ձեր ամբողջական թվային պորտֆոլիոն։</p>
<h2>✅ Առավելություն նոր մրցակիցների նկատմամբ</h2>
<p>Ամեն օր շուկա են մտնում նոր երիտասարդ նախաձեռնություններ, որոնք ակտիվորեն օգտագործում են նորագույն գործիքները։ Ձեր տարիների իրական փորձը համադրելով <a href="/services/web-development">ժամանակակից կայքի</a> հետ՝ դուք ամրապնդում եք ձեր մրցակցային դիրքը։</p>
<h2>✅ Նոր հաճախորդներ և զարգացման հնարավորություններ</h2>
<p>Պաշտոնական կայքը կարող է ձեր բիզնեսը հասանելի դարձնել այն մարդկանց, որոնք դեռ չեն ճանաչում ձեզ, բայց որոնողական համակարգերում փնտրում են ձեր առաջարկած ապրանքներն ու ծառայությունները։</p>
<p>Իսկ պատվերների, առցանց գրանցումների, վճարումների և այլ գործառույթների ներդրմամբ կայքը կարող է դառնալ ոչ միայն ներկայացուցչական հարթակ, այլև բիզնեսի առօրյա աշխատանքը հեշտացնող գործիք։</p>
<p>Եթե ձեր բիզնեսն արդեն ունի ամուր արմատներ, ժամանակն է տալ նրան այն թվային պաշտպանվածությունն ու տեսքը, որին նա իսկապես արժանի է։ 🏆</p>',
                    'ru' => '<p>«Мы уже много лет на рынке, клиенты нас знают, дела идут. Зачем нам сайт?» 💬</p>
<p>Если ваш бизнес работает 5, 10 или больше лет, такой подход кажется вполне естественным. Вы уже доказали своё качество, и у вас есть преданная аудитория. Но давайте посмотрим на реальность глазами цифровой безопасности. 🛡️</p>
<p>Представьте, что у вас известный магазин музыкальных инструментов 🎸, который за 10 лет заработал безупречную репутацию.</p>
<p>Поскольку вы ещё не зарегистрировали официальный домен, соответствующий вашему бренду (.am), однажды мошенники могут зарегистрировать его 🌐, создать сайт от имени вашего магазина, разместить ваш ассортимент, подключить онлайн-оплату и имитацию службы доставки. 🚨</p>
<p>Используя доверие, которое вы создавали годами, они могут выманивать деньги у ваших клиентов. 💸</p>
<p>Пока вы начнёте разбираться и решать проблему в правовом поле ⚖️, могут пострадать многие люди, а репутация вашего бизнеса получит серьёзный удар.</p>
<p>Между тем своевременная регистрация собственного домена могла бы не допустить регистрацию этого адреса кем-то другим, а официальный сайт помог бы клиентам узнать настоящий цифровой адрес бизнеса. 🔒</p>
<p>Конечно, это не значит, что собственный домен полностью защищает бренд от мошенничества. Поддельные сайты могут появиться и на других похожих адресах. Однако официальное цифровое присутствие помогает клиентам узнать настоящий адрес вашего бизнеса и снижает определённые риски.</p>
<h2>В цифровом мире сайт является «тяжёлой артиллерией» бизнеса. 🎯</h2>
<p>Если она в ваших руках, то стреляет в пользу вашего бизнеса и приносит пользу. Если же вы ещё не сформировали официальное цифровое присутствие, всегда есть риск, что этим пробелом воспользуются против вас. ⚠️</p>
<p>И всё же обеспечение кибербезопасности клиентов лишь защитная сторона этого инструмента. Официальный сайт является мощным инструментом развития. 🚀</p>
<h2>✅ Прочное доверие крупных партнёров</h2>
<p>Серьёзные организации, международные партнёры и крупные проекты перед началом сотрудничества часто изучают официальный ресурс компании. Хорошо продуманный сайт показывает ваш масштаб и надёжность.</p>
<h2>✅ Ваша история и ценности в одном месте</h2>
<p>Годы работы, крупные реализованные проекты, отзывы клиентов и сертификаты не могут полностью уместиться в быстро обновляемой ленте соцсетей. На сайте они складываются в ваше полноценное цифровое портфолио.</p>
<h2>✅ Преимущество перед новыми конкурентами</h2>
<p>Каждый день на рынок выходят новые молодые проекты, которые активно используют новейшие инструменты. Сочетая годы реального опыта с <a href="/ru/services/web-development">современным сайтом</a>, вы укрепляете свою конкурентную позицию.</p>
<h2>✅ Новые клиенты и возможности для развития</h2>
<p>Официальный сайт может сделать ваш бизнес доступным для людей, которые ещё не знают вас, но ищут в поисковых системах ваши товары и услуги.</p>
<p>А с внедрением заказов, онлайн-записи, оплаты и других функций сайт может стать не только представительской площадкой, но и инструментом, который облегчает ежедневную работу бизнеса.</p>
<p>Если у вашего бизнеса уже крепкие корни, пора дать ему ту цифровую защищённость и тот облик, которых он действительно заслуживает. 🏆</p>',
                    'en' => '<p>"We have been on the market for years, customers know us, business is going well. Why do we need a website?" 💬</p>
<p>If your business has been running for 5, 10 or more years, this seems like a very natural view. You have already proven your quality and have a loyal audience. But let\'s look at reality through the eyes of digital security. 🛡️</p>
<p>Imagine you own a well-known musical instrument store 🎸 that has built a spotless reputation over 10 years.</p>
<p>Because you have not yet registered the official domain that matches your brand (.am), one day fraudsters could register it 🌐, create a website under your store\'s name, list your products, connect an online payment system and imitate a delivery service. 🚨</p>
<p>Using the trust you have built over the years, they could extort money from your customers. 💸</p>
<p>By the time you start sorting out and resolving the problem through legal channels ⚖️, many people may have been harmed, and your business\'s reputation will take a heavy blow.</p>
<p>Yet registering your own domain in time could have stopped someone else from registering that exact address, and an official website would have helped customers recognize your business\'s real digital address. 🔒</p>
<p>Of course, this does not mean that owning a domain fully protects a brand from fraud. Fake websites can also be set up on other, similar addresses. But an official digital presence helps customers recognize your business\'s real address and reduces certain risks.</p>
<h2>In the digital world, a website is your business\'s "heavy artillery". 🎯</h2>
<p>If it is in your hands, it fires in your business\'s favor and brings benefits. If you have not yet established your official digital presence, there is always a risk that the gap could be used against you. ⚠️</p>
<p>Still, protecting your customers\' cybersecurity is only the defensive side of this tool. An official website is a powerful tool for growth. 🚀</p>
<h2>✅ Strong trust with major partners</h2>
<p>Serious organizations, international partners and large projects often review a company\'s official website before they start working together. A well-built website shows your scale and reliability.</p>
<h2>✅ Your story and values in one place</h2>
<p>Years of work, major completed projects, customer reviews and certificates cannot fully fit into the fast-moving social media feed. On a website, they form your complete digital portfolio.</p>
<h2>✅ An edge over new competitors</h2>
<p>New young ventures enter the market every day and actively use the latest tools. By combining your years of real experience with a <a href="/en/services/web-development">modern website</a>, you strengthen your competitive position.</p>
<h2>✅ New customers and growth opportunities</h2>
<p>An official website can make your business visible to people who do not know you yet but are searching for the products and services you offer.</p>
<p>And with orders, online bookings, payments and other features, a website can become not only a showcase but also a tool that makes your business\'s daily work easier.</p>
<p>If your business already has strong roots, it is time to give it the digital protection and image it truly deserves. 🏆</p>',
                ],
            ],
            'welcome-to-i-must' => [
                'is_active' => true,
                'published_at' => '2026-12-12',
                'category' => ['hy' => 'Նորություններ', 'ru' => 'Новости', 'en' => 'News'],
                'author' => $author,
                'title' => ['hy' => 'Բարի գալուստ I MUST', 'ru' => 'Добро пожаловать в I MUST', 'en' => 'Welcome to I MUST'],
                'excerpt' => ['hy' => 'Ծանոթացեք I MUST մարքեթինգային գործակալությանը՝ փորձառու մասնագետների թիմ, որը մեկ տանիքի տակ է համախմբել ռազմավարությունը, տեխնոլոգիան և բովանդակությունը։', 'ru' => 'Знакомьтесь с маркетинговым агентством I MUST: командой опытных специалистов, которая объединила стратегию, технологии и контент под одной крышей.', 'en' => 'Meet I MUST, a marketing agency that brings experienced specialists in strategy, technology and content together under one roof.'],
                'cover' => $this->image('blog/welcome-to-i-must.webp', 'posts'),
                'cover_alt' => ['hy' => 'Երեք ապակե սալիկ՝ գծապատկեր, նոութբուք և տեսախցիկ, միացված լուսավոր գծերով', 'ru' => 'Три стеклянные плитки с графиком, ноутбуком и камерой, соединённые светящимися линиями', 'en' => 'Three glass tiles with a chart, a laptop and a camera, joined by glowing lines'],
                'body' => [
                    'hy' => '<p>Այսօր ուզում ենք կիսվել մի նորությամբ, որի շուրջ երկար ու մեծ նվիրումով աշխատել ենք։ Ծանոթացեք, սա «I MUST» մարքեթինգային գործակալությունն է 📈։</p>
<p>Մենք ստեղծել ենք մասնագիտական միջավայր, որտեղ բիզնեսը կարող է ստանալ իր կարիքներին համապատասխան մարքեթինգային լուծումներ, խորքային մոտեցում և իրական արդյունքի ուղղված համագործակցություն 🤝։</p>
<h2>Մեկ տանիքի տակ</h2>
<p>Դրա համար մենք մեկ տանիքի տակ ենք համախմբել տարբեր ոլորտներում երկար տարիների փորձ ունեցող մասնագետների։ Մեր թիմում կողք կողքի աշխատում են ռազմավարության մասնագետներ, թվային մարքեթինգի փորձագետներ, ծրագրավորողներ, բովանդակության ստեղծման մասնագետներ, դիզայներներ, թիրախային գովազդի մասնագետներ, ավտոմատացման մասնագետներ, ֆոտո և վիդեո նկարահանման մասնագետներ, որոնք անցել են իրական նախագծերի բովով, ունեն եզակի փորձառություն, գիտեն շուկայի նրբությունները և ամենակարևորը՝ սիրում են այն, ինչ անում են 💼։</p>
<h2>Ինչո՞ւ «I MUST»</h2>
<p>Մենք հավատացած ենք, որ յուրաքանչյուր հաջողված բիզնեսի հիմքում կա այն ներքին վճռականությունը, որը ստիպում է շարժվել առաջ, չհանձնվել ու հասնել ակնկալվող վերջնարդյունքին 🎯։ Մենք այստեղ ենք՝ ձեր բիզնեսի այդ վճռականության հուսալի թիկունքը դառնալու համար։</p>
<p>Եթե ձեր բրենդը պատրաստ է նոր ձեռքբերումների, <a href="/contact">կապվեք մեզ</a> կարճ նամակի կամ հեռախոսազանգի միջոցով, եկեք թեյի շուրջ զրուցենք ձեր նպատակներից ու գտնենք դրանց հասնելու լավագույն ուղին 💡։</p>
<p>Բարի գալուստ «I MUST»։</p>',
                    'ru' => '<p>Сегодня мы хотим поделиться новостью, над которой долго и с большой самоотдачей работали. Знакомьтесь: это маркетинговое агентство I MUST 📈.</p>
<p>Мы создали профессиональную среду, в которой бизнес может получить маркетинговые решения под свои задачи, глубокий подход и сотрудничество, нацеленное на реальный результат 🤝.</p>
<h2>Под одной крышей</h2>
<p>Для этого мы собрали под одной крышей специалистов с многолетним опытом в разных сферах. В нашей команде бок о бок работают стратеги, эксперты по цифровому маркетингу, разработчики, создатели контента, дизайнеры, специалисты по таргетированной рекламе и автоматизации, фотографы и видеографы. Все они прошли через реальные проекты, обладают уникальным опытом, знают тонкости рынка и, самое главное, любят то, что делают 💼.</p>
<h2>Почему I MUST</h2>
<p>Мы уверены, что в основе каждого успешного бизнеса лежит внутренняя решимость, которая заставляет двигаться вперёд, не сдаваться и добиваться ожидаемого результата 🎯. Мы здесь, чтобы стать надёжной опорой этой решимости для вашего бизнеса.</p>
<p>Если ваш бренд готов к новым достижениям, <a href="/ru/contact">свяжитесь с нами</a> коротким письмом или звонком. Давайте за чашкой чая обсудим ваши цели и найдём лучший путь к ним 💡.</p>
<p>Добро пожаловать в I MUST.</p>',
                    'en' => '<p>Today we want to share news we have worked on for a long time and with great dedication. Meet I MUST, a marketing agency 📈.</p>
<p>We have built a professional environment where a business can get marketing solutions that fit its needs, an in-depth approach and a partnership focused on real results 🤝.</p>
<h2>Under one roof</h2>
<p>To make this possible, we brought together specialists with many years of experience in different fields. Strategists, digital marketing experts, developers, content creators, designers, targeted advertising and automation specialists, photographers and videographers work side by side in our team. They have been through real projects, bring unique experience, know the market inside out and, most importantly, love what they do 💼.</p>
<h2>Why I MUST</h2>
<p>We believe that behind every successful business there is an inner determination that keeps it moving forward, refusing to give up and reaching the result it set out to achieve 🎯. We are here to be a reliable source of support for that determination in your business.</p>
<p>If your brand is ready for new achievements, <a href="/en/contact">get in touch</a> with a short message or a phone call. Let us talk about your goals over a cup of tea and find the best way to reach them 💡.</p>
<p>Welcome to I MUST.</p>',
                ],
            ],
            'i-must-talks-your-expertise-as-a-video-story' => [
                'is_active' => true,
                'published_at' => '2026-12-12',
                'category' => ['hy' => 'Վիդեո', 'ru' => 'Видео', 'en' => 'Video'],
                'author' => $author,
                'title' => ['hy' => 'I MUST Talks. Ձեր մասնագիտական փորձը՝ ամբողջական տեսապատմության ձևաչափով', 'ru' => 'I MUST Talks: ваш профессиональный опыт в формате полноценной видеоистории', 'en' => 'I MUST Talks: your professional expertise as a complete video story'],
                'excerpt' => ['hy' => 'Դուք ունեք մասնագիտական գիտելիք և փորձառություն։ Մենք կօգնենք դրանք հասանելի դարձնել ավելի լայն լսարանի։', 'ru' => 'У вас есть профессиональные знания и опыт. Мы поможем сделать их доступными для более широкой аудитории.', 'en' => 'You have professional knowledge and experience. We help make them accessible to a wider audience.'],
                'cover' => $this->image('blog/i-must-talks.webp', 'posts'),
                'cover_alt' => ['hy' => 'I MUST Talks հարցազրույցի ստուդիա՝ երկու բազկաթոռով, տեսախցիկով և լույսերով', 'ru' => 'Студия интервью I MUST Talks с двумя креслами, камерой и светом', 'en' => 'I MUST Talks interview studio with two armchairs, a camera and lights'],
                'body' => [
                    'hy' => '<p>Դուք ունեք մասնագիտական գիտելիք և փորձառություն։ Մենք կօգնենք դրանք հասանելի դարձնել ավելի լայն լսարանի։</p>
<p>Ամեն մասնագետ չէ, որ ակտիվ է սոցիալական մեդիայում։ Բայց յուրաքանչյուր մասնագիտական ոլորտում կան թեմաներ, որոնց շուրջ խորքային ու հասկանալի քննարկումները կարող են օգտակար լինել լայն լսարանի համար։</p>
<p>I MUST Talks-ը նախատեսված է մասնագետների, բժիշկների, կազմակերպությունների ղեկավարների և ոլորտային փորձագետների համար, որոնք ցանկանում են ներկայացնել իրենց գիտելիքները, փորձառությունն ու մասնագիտական մոտեցումները։</p>
<h2>Ինչպիսի՞ն է հիմնական ձևաչափը</h2>
<p>Մոտ 30 րոպե տևողությամբ կառուցվածքային հարցազրույց՝ նախապես ընտրված մասնագիտական թեմայի շուրջ։</p>
<p>Հարցազրույցը վարում է լրագրող և հաղորդավար, իսկ թեման, հարցաշարը և քննարկման տրամաբանությունը նախապես համաձայնեցվում են մասնակցի հետ։</p>
<p>Նկարահանումը կազմակերպվում է հորիզոնական ձևաչափով՝ կայքում, YouTube-ում, Facebook-ում և LinkedIn-ում կիրառելու հնարավորությամբ։</p>
<p>Կադրավորումը նախապես պլանավորվում է նաև հետագայում առանձին ուղղահայաց տեսանյութեր պատրաստելու նպատակով։</p>
<h2>Համագործակցությունը կարող է ներառել</h2>
<ul><li>Թեմայի և հարցաշարի նախապատրաստում</li><li>Լրագրողի և հաղորդավարի մասնակցություն</li><li>Նկարահանման կազմակերպում</li><li>Պրոֆեսիոնալ ձայնագրություն և լուսավորություն</li><li>Ամբողջական հարցազրույցի մոնտաժ</li><li>Ենթագրերի պատրաստում</li><li>YouTube-ի և այլ հարթակների համար հրապարակման նյութեր</li><li>Առանձին թեմատիկ տեսանյութերի պատրաստում</li><li>Ուղղահայաց կարճ տեսանյութերի ստեղծում</li><li>Հարցազրույցի հիման վրա տեքստային հոդվածի մշակում</li></ul>
<blockquote><p>Մեկ մասնագիտական զրույցը կարող է դառնալ երկարաժամկետ բովանդակության հիմք։</p></blockquote>
<p>Վերջնական նյութերի քանակը, ձևաչափերը և օգտագործման պայմանները որոշվում են համագործակցության շրջանակում։</p>
<p><a href="/contact">Կապվեք մեզ հետ</a>, եկեք քննարկենք ձեր մասնագիտության առանձնահատկությունները, ընտրենք հետաքրքիր թեմա և միասին մշակենք այն ներկայացնելու լավագույն ձևաչափը։</p>
<p><a href="/services/i-must-talks">I MUST Talks</a>. Երբ մասնագիտական փորձը դառնում է հանրությանը հասանելի բովանդակություն։</p>',
                    'ru' => '<p>У вас есть профессиональные знания и опыт. Мы поможем сделать их доступными для более широкой аудитории.</p>
<p>Не каждый специалист активен в социальных сетях. Но в любой профессиональной сфере есть темы, глубокое и понятное обсуждение которых может быть полезно широкой аудитории.</p>
<p>I MUST Talks создан для специалистов, врачей, руководителей организаций и отраслевых экспертов, которые хотят рассказать о своих знаниях, опыте и профессиональных подходах.</p>
<h2>Каков основной формат</h2>
<p>Структурированное интервью продолжительностью около 30 минут на заранее выбранную профессиональную тему.</p>
<p>Интервью ведёт журналист и ведущий, а тема, вопросы и логика беседы заранее согласовываются с участником.</p>
<p>Съёмка ведётся в горизонтальном формате, чтобы видео можно было использовать на сайте, в YouTube, Facebook и LinkedIn.</p>
<p>Кадрирование заранее планируется и с расчётом на то, чтобы позже сделать отдельные вертикальные ролики.</p>
<h2>Сотрудничество может включать</h2>
<ul><li>Подготовку темы и вопросов</li><li>Участие журналиста и ведущего</li><li>Организацию съёмки</li><li>Профессиональную запись звука и свет</li><li>Монтаж полного интервью</li><li>Подготовку субтитров</li><li>Материалы для публикации в YouTube и на других платформах</li><li>Отдельные тематические ролики</li><li>Короткие вертикальные видео</li><li>Текстовую статью на основе интервью</li></ul>
<blockquote><p>Один профессиональный разговор может стать основой для контента на долгое время.</p></blockquote>
<p>Количество итоговых материалов, их форматы и условия использования определяются в рамках сотрудничества.</p>
<p><a href="/ru/contact">Свяжитесь с нами</a>: обсудим особенности вашей профессии, выберем интересную тему и вместе найдём лучший формат, чтобы её раскрыть.</p>
<p><a href="/ru/services/i-must-talks">I MUST Talks</a>. Когда профессиональный опыт становится контентом, доступным каждому.</p>',
                    'en' => '<p>You have professional knowledge and experience. We help make them accessible to a wider audience.</p>
<p>Not every specialist is active on social media. Yet every profession has topics where an in-depth, clear conversation can be useful to a wide audience.</p>
<p>I MUST Talks is designed for specialists, doctors, heads of organizations and industry experts who want to share their knowledge, experience and professional approach.</p>
<h2>The main format</h2>
<p>A structured interview of about 30 minutes on a professional topic chosen in advance.</p>
<p>The interview is led by a journalist and host, and the topic, questions and flow of the conversation are agreed with the guest beforehand.</p>
<p>It is filmed in landscape format, ready to use on a website, YouTube, Facebook and LinkedIn.</p>
<p>The framing is also planned so that separate vertical videos can be cut from it later.</p>
<h2>The collaboration can include</h2>
<ul><li>Preparing the topic and questions</li><li>A journalist and host</li><li>Organizing the shoot</li><li>Professional sound recording and lighting</li><li>Editing the full interview</li><li>Subtitles</li><li>Publishing materials for YouTube and other platforms</li><li>Separate videos on individual topics</li><li>Short vertical videos</li><li>A written article based on the interview</li></ul>
<blockquote><p>One professional conversation can become the foundation for content that lasts.</p></blockquote>
<p>The number of final materials, their formats and terms of use are agreed as part of the collaboration.</p>
<p><a href="/en/contact">Get in touch</a> to discuss what makes your profession unique, choose an interesting topic and find the best format to present it together.</p>
<p><a href="/en/services/i-must-talks">I MUST Talks</a>. When professional experience becomes content everyone can access.</p>',
                ],
            ],
            'print-design-still-matters' => [
                'is_active' => true,
                'published_at' => '2026-12-12',
                'category' => ['hy' => 'Դիզայն', 'ru' => 'Дизайн', 'en' => 'Design'],
                'author' => $author,
                'title' => ['hy' => 'Թվային դարում էլ տպագրական դիզայնը կարևոր է', 'ru' => 'Печатный дизайн важен и в цифровую эпоху', 'en' => 'Print design still matters in the digital age'],
                'excerpt' => ['hy' => 'Դիզայնը միայն Instagram-ի հրապարակում կամ կայքի արտաքին տեսք չէ։ Հաճախորդի փորձառությունը երբեմն շարունակվում է թղթի վրա։', 'ru' => 'Дизайн это не только публикация в Instagram или внешний вид сайта. Иногда опыт клиента продолжается на бумаге.', 'en' => 'Design is more than an Instagram post or the look of a website. Sometimes the customer experience continues on paper.'],
                'cover' => $this->image('blog/print-design.webp', 'posts'),
                'cover_alt' => ['hy' => 'Բրոշյուր, այցեքարտեր, բուկլետ և գունային նմուշներ ապակե հարթակի վրա', 'ru' => 'Брошюра, визитки, буклет и образцы цветов на стеклянной платформе', 'en' => 'A brochure, business cards, a booklet and color swatches on a glass platform'],
                'body' => [
                    'hy' => '<p>Դիզայնը միայն Instagram-ի հրապարակում կամ կայքի արտաքին տեսք չէ։</p>
<p>Պատկերացրեք՝ ռեստորանում ձեզ տրամադրում են մենյու, որտեղ ուտեստների անունները դժվար է կարդալ, գները խառնված են նկարագրություններին, իսկ բաժինները հստակ առանձնացված չեն։</p>
<p>Նույնիսկ լավ խոհանոց ունենալու դեպքում այդ փորձառությունը կարող է անհարմար լինել։</p>
<p>Նույն սկզբունքը գործում է կատալոգների, բուկլետների, ծառայությունների ներկայացման թերթիկների և այլ <a href="/services#catalogue">տպագրական նյութերի</a> դեպքում։</p>
<h2>Ավելին, քան գեղեցիկ տեսքը</h2>
<p>Այստեղ դիզայնի նպատակը ոչ միայն գեղեցիկ տեսք ապահովելն է, այլև տեղեկատվությունը տրամաբանական հերթականությամբ ներկայացնելը։</p>
<p>Կարևոր են տառատեսակների ընթեռնելիությունը, գույների համադրությունը, էջերի կառուցվածքը, պատկերների որակը և տպագրական տեխնիկական պահանջները։</p>
<p>Լավ մշակված տպագրական նյութը նաև պետք է համապատասխանի բրենդի ընդհանուր ոճին։</p>
<blockquote><p>Հաճախորդի փորձառությունը չի սահմանափակվում էկրանով։ Երբեմն այն շարունակվում է թղթի վրա։</p></blockquote>',
                    'ru' => '<p>Дизайн это не только публикация в Instagram или внешний вид сайта.</p>
<p>Представьте, что в ресторане вам приносят меню, где названия блюд трудно прочитать, цены перемешаны с описаниями, а разделы чётко не выделены.</p>
<p>Даже при хорошей кухне такой опыт может оказаться неудобным.</p>
<p>Тот же принцип действует для каталогов, буклетов, листовок с описанием услуг и других <a href="/ru/services#catalogue">печатных материалов</a>.</p>
<h2>Больше, чем красивый вид</h2>
<p>Здесь задача дизайна не только в том, чтобы выглядеть красиво, но и в том, чтобы подать информацию в логичной последовательности.</p>
<p>Важны читаемость шрифтов, сочетание цветов, структура страниц, качество изображений и технические требования печати.</p>
<p>Хорошо проработанный печатный материал также должен соответствовать общему стилю бренда.</p>
<blockquote><p>Опыт клиента не ограничивается экраном. Иногда он продолжается на бумаге.</p></blockquote>',
                    'en' => '<p>Design is more than an Instagram post or the look of a website.</p>
<p>Imagine a restaurant hands you a menu where the dish names are hard to read, prices are mixed in with descriptions and the sections are not clearly separated.</p>
<p>Even with a great kitchen, that experience can feel uncomfortable.</p>
<p>The same principle applies to catalogues, booklets, service leaflets and other <a href="/en/services#catalogue">printed materials</a>.</p>
<h2>More than good looks</h2>
<p>Here the goal of design is not only to look good, but to present information in a logical order.</p>
<p>Readable typefaces, color combinations, page structure, image quality and the technical requirements of print all matter.</p>
<p>Well-crafted printed material should also match the overall style of the brand.</p>
<blockquote><p>The customer experience is not limited to a screen. Sometimes it continues on paper.</p></blockquote>',
                ],
            ],
            'why-good-specialists-are-not-always-known' => [
                'is_active' => true,
                'published_at' => '2026-12-12',
                'category' => ['hy' => 'Անձնական բրենդինգ և PR', 'ru' => 'Личный бренд и PR', 'en' => 'Personal branding & PR'],
                'author' => $author,
                'title' => ['hy' => 'Ինչո՞ւ լավ մասնագետի անունը միշտ չէ, որ հայտնի է', 'ru' => 'Почему имя хорошего специалиста известно не всегда', 'en' => 'Why a good specialist is not always well known'],
                'excerpt' => ['hy' => 'Կարելի է լինել շատ լավ մասնագետ և միաժամանակ գրեթե անտեսանելի լինել հանրային դաշտում։', 'ru' => 'Можно быть очень хорошим специалистом и при этом оставаться почти незаметным в публичном поле.', 'en' => 'You can be an excellent specialist and still be almost invisible to the public.'],
                'cover' => $this->image('blog/personal-branding.webp', 'posts'),
                'cover_alt' => ['hy' => 'Մասնագետի ապակե կիսանդրի լուսարձակի տակ՝ խոսափողով և պրոֆիլի քարտով', 'ru' => 'Стеклянный бюст специалиста в свете прожектора, с микрофоном и карточкой профиля', 'en' => 'A glass bust of a specialist in a spotlight, with a microphone and a profile card'],
                'body' => [
                    'hy' => '<p>Կարելի է լինել շատ լավ մասնագետ և միաժամանակ գրեթե անտեսանելի լինել հանրային դաշտում։</p>
<p>Դա հաճախ հանդիպում է այն ոլորտներում, որտեղ մասնագետի հիմնական ուշադրությունը կենտրոնացած է իր աշխատանքի վրա։</p>
<p>Բժիշկը բուժում է պացիենտներին, իրավաբանը զբաղվում է գործերով, ճարտարապետը նախագծում է, իսկ ինժեները լուծում է տեխնիկական խնդիրներ։</p>
<p>Հանրային ներկայությամբ զբաղվելու ժամանակ հաճախ պարզապես չի մնում։</p>
<p>Սակայն այսօր մասնագիտական փորձն ու դրա հասանելի ներկայացումը երկու առանձին հարց են։</p>
<h2>Հանգիստ և հետևողական ներկայություն</h2>
<p>Հանրային ներկայությունը չի նշանակում ամեն օր տեսանյութ նկարել, բոլոր թեմաներից խոսել կամ ամեն գնով ուշադրություն գրավել։</p>
<p>Այն կարող է կառուցվել շատ ավելի հանգիստ ու հետևողական ձևով՝ մասնագիտական հոդվածներով, <a href="/services/i-must-talks">հարցազրույցներով</a>, իրականացված աշխատանքների ներկայացմամբ և հանրությանը հետաքրքրող հարցերի պարզ բացատրությամբ։</p>
<p>Այստեղ կարևոր են նաև ճշգրտությունը և մասնագիտական սահմանների պահպանումը։</p>
<blockquote><p><a href="/services#catalogue">Անձնական բրենդինգի</a> նպատակը մասնագետի իրական փորձը չափազանցնելը չէ։ Նպատակն այդ փորձը ճանաչելի ու հասկանալի դարձնելն է։</p></blockquote>',
                    'ru' => '<p>Можно быть очень хорошим специалистом и при этом оставаться почти незаметным в публичном поле.</p>
<p>Так часто бывает в профессиях, где всё внимание специалиста сосредоточено на самой работе.</p>
<p>Врач лечит пациентов, юрист ведёт дела, архитектор проектирует, а инженер решает технические задачи.</p>
<p>На публичное присутствие часто просто не остаётся времени.</p>
<p>Однако сегодня профессиональный опыт и его понятная подача это два разных вопроса.</p>
<h2>Спокойное и последовательное присутствие</h2>
<p>Публичное присутствие не означает каждый день снимать видео, высказываться на любые темы или любой ценой привлекать внимание.</p>
<p>Его можно выстраивать гораздо спокойнее и последовательнее: через профессиональные статьи, <a href="/ru/services/i-must-talks">интервью</a>, рассказ о выполненных работах и простые объяснения вопросов, которые интересуют людей.</p>
<p>Здесь важны также точность и соблюдение профессиональных границ.</p>
<blockquote><p>Цель <a href="/ru/services#catalogue">личного бренда</a> не в том, чтобы преувеличить реальный опыт специалиста, а в том, чтобы сделать этот опыт узнаваемым и понятным.</p></blockquote>',
                    'en' => '<p>You can be an excellent specialist and still be almost invisible to the public.</p>
<p>This often happens in fields where a specialist puts all their attention into the work itself.</p>
<p>A doctor treats patients, a lawyer handles cases, an architect designs and an engineer solves technical problems.</p>
<p>There is often simply no time left for a public presence.</p>
<p>Today, however, professional experience and presenting it clearly are two separate questions.</p>
<h2>A calm, consistent presence</h2>
<p>A public presence does not mean filming a video every day, speaking on every topic or chasing attention at any cost.</p>
<p>It can be built in a much calmer and more consistent way: through professional articles, <a href="/en/services/i-must-talks">interviews</a>, showing completed work and plain explanations of questions people care about.</p>
<p>Accuracy and respect for professional boundaries matter here too.</p>
<blockquote><p>The goal of <a href="/en/services#catalogue">personal branding</a> is not to exaggerate a specialist’s real experience. It is to make that experience recognizable and easy to understand.</p></blockquote>',
                ],
            ],
            'sometimes-you-need-research-not-new-ads' => [
                'is_active' => true,
                'published_at' => '2026-12-12',
                'category' => ['hy' => 'Մարքեթինգային ռազմավարություն', 'ru' => 'Маркетинговая стратегия', 'en' => 'Marketing strategy'],
                'author' => $author,
                'title' => ['hy' => 'Ինչո՞ւ է երբեմն պետք ոչ թե նոր գովազդ, այլ խորը հետազոտություն', 'ru' => 'Почему иногда нужна не новая реклама, а глубокое исследование', 'en' => 'Why you sometimes need in-depth research, not new ads'],
                'excerpt' => ['hy' => 'Երբ վաճառքները չեն աճում, առաջին լուծումը հաճախ թվում է գովազդային բյուջեն ավելացնելը։ Բայց արդյո՞ք խնդիրը միշտ գովազդն է։', 'ru' => 'Когда продажи не растут, первым решением часто кажется увеличить рекламный бюджет. Но всегда ли проблема в рекламе?', 'en' => 'When sales stop growing, the first fix often seems to be a bigger ad budget. But is advertising always the problem?'],
                'cover' => $this->image('blog/marketing-research.webp', 'posts'),
                'cover_alt' => ['hy' => 'Խոշորացույց վերլուծական վահանակի վրա՝ գծապատկերներով և վաճառքի ձագարով', 'ru' => 'Лупа над аналитической панелью с графиками и воронкой продаж', 'en' => 'A magnifying glass over an analytics dashboard with charts and a sales funnel'],
                'body' => [
                    'hy' => '<p>Երբ վաճառքները չեն աճում, առաջին լուծումը հաճախ թվում է գովազդային բյուջեն ավելացնելը։</p>
<p>Բայց արդյո՞ք խնդիրը միշտ գովազդն է։</p>
<p>Պատկերացրեք՝ ընկերությունը մատուցում է որակյալ ծառայություն, ունի գեղեցիկ էջեր և պարբերաբար գովազդ է միացնում, սակայն հաճախորդների քանակը չի համապատասխանում սպասումներին։</p>
<h2>Պատճառները կարող են տարբեր լինել</h2>
<ul><li>Գուցե առաջարկը հստակ չէ</li><li>Գուցե գինը չի համապատասխանում ընտրված լսարանի հնարավորություններին</li><li>Հնարավոր է՝ մրցակիցներն այլ առավելություններ են շեշտադրում, իսկ ձեր ընկերության իրական ուժեղ կողմերն ընդհանրապես չեն հաղորդվում</li></ul>
<p>Այստեղ անհրաժեշտ է ոչ թե անմիջապես նոր գովազդ պատրաստել, այլ ուսումնասիրել իրավիճակը։</p>
<h2>Սկսեք հարցերից</h2>
<p>Ովքե՞ր են ձեր հաճախորդները։ Ինչո՞ւ են ընտրում ձեզ։ Ինչո՞ւ են երբեմն ընտրում մրցակցին։ Ի՞նչ հարցեր են տալիս մինչև պատվիրելը։</p>
<p><a href="/services#catalogue">Շուկայի, մրցակիցների և հաճախորդների կարիքների ուսումնասիրությունը</a> կարող է օգնել այս հարցերին ավելի հիմնավորված պատասխաններ գտնել։</p>
<p>Հետազոտությունը նույնպես չի վերացնում բոլոր անորոշությունները, բայց նվազեցնում է կույր որոշումներ կայացնելու անհրաժեշտությունը։</p>
<blockquote><p><a href="/services#catalogue">Մարքեթինգային ռազմավարությունը</a> սկսվում է հասկանալուց, թե իրականում ինչ խնդիր ենք փորձում լուծել։</p></blockquote>',
                    'ru' => '<p>Когда продажи не растут, первым решением часто кажется увеличить рекламный бюджет.</p>
<p>Но всегда ли проблема в рекламе?</p>
<p>Представьте: компания оказывает качественные услуги, у неё красивые страницы, она регулярно запускает рекламу, но количество клиентов не соответствует ожиданиям.</p>
<h2>Причины могут быть разными</h2>
<ul><li>Возможно, предложение сформулировано нечётко</li><li>Возможно, цена не соответствует возможностям выбранной аудитории</li><li>Возможно, конкуренты делают акцент на других преимуществах, а реальные сильные стороны вашей компании вообще не доносятся до клиентов</li></ul>
<p>В такой ситуации нужно не сразу готовить новую рекламу, а изучить положение дел.</p>
<h2>Начните с вопросов</h2>
<p>Кто ваши клиенты? Почему они выбирают вас? Почему иногда выбирают конкурента? Какие вопросы они задают перед заказом?</p>
<p><a href="/ru/services#catalogue">Исследование рынка, конкурентов и потребностей клиентов</a> помогает найти более обоснованные ответы на эти вопросы.</p>
<p>Исследование тоже не устраняет всю неопределённость, но снижает необходимость принимать решения вслепую.</p>
<blockquote><p><a href="/ru/services#catalogue">Маркетинговая стратегия</a> начинается с понимания того, какую задачу мы на самом деле пытаемся решить.</p></blockquote>',
                    'en' => '<p>When sales stop growing, the first fix often seems to be a bigger advertising budget.</p>
<p>But is advertising always the problem?</p>
<p>Imagine a company that offers a quality service, has good-looking pages and runs ads regularly, yet the number of customers falls short of expectations.</p>
<h2>The reasons can vary</h2>
<ul><li>Perhaps the offer is not clear</li><li>Perhaps the price does not match what the chosen audience can afford</li><li>Perhaps competitors highlight other advantages, while your company’s real strengths are not communicated at all</li></ul>
<p>In this situation, the answer is not to make new ads right away but to study what is really going on.</p>
<h2>Start with questions</h2>
<p>Who are your customers? Why do they choose you? Why do they sometimes choose a competitor? What do they ask before they order?</p>
<p><a href="/en/services#catalogue">Research into the market, competitors and customer needs</a> can help find better-grounded answers to these questions.</p>
<p>Research does not remove every uncertainty either, but it reduces the need to make decisions blindly.</p>
<blockquote><p><a href="/en/services#catalogue">Marketing strategy</a> starts with understanding what problem we are actually trying to solve.</p></blockquote>',
                ],
            ],
            'start-your-digital-presence-with-a-website' => [
                'is_active' => true,
                'published_at' => '2026-12-13',
                'category' => $category,
                'author' => $author,
                'title' => ['hy' => 'Սկսեք ձեր բիզնեսի թվային ներկայությունը սեփական կայքից', 'ru' => 'Начните цифровое присутствие бизнеса с собственного сайта', 'en' => 'Start your business\'s digital presence with its own website'],
                'excerpt' => ['hy' => 'Նոր կայք ստեղծելիս կամ գործողը վերակառուցելիս կարևոր է ոչ միայն դիզայնը։ Կայքը պետք է հասկանալի ներկայացնի ձեր գործունեությունը և հարմար լինի կառավարման համար։', 'ru' => 'При создании нового сайта или переработке существующего важен не только дизайн. Сайт должен понятно представлять вашу деятельность и быть удобным в управлении.', 'en' => 'When you build a new website or rebuild an old one, design is not the only thing that matters. The site has to explain what you do clearly and be easy to manage.'],
                'cover' => $this->image('blog/website.webp', 'posts'),
                'cover_alt' => ['hy' => 'Կայքի դասավորություն նոութբուքի և հեռախոսի էկրաններին', 'ru' => 'Макет сайта на экранах ноутбука и телефона', 'en' => 'A website layout on a laptop and a phone screen'],
                'body' => [
                    'hy' => '<p>Նոր կայք ստեղծելու կամ գործողը վերակառուցելու ժամանակ կարևոր է ոչ միայն դիզայնը։</p>
<p>Կայքը պետք է հասկանալի ներկայացնի ձեր գործունեությունը, օգնի հաճախորդին գտնել անհրաժեշտ տեղեկատվությունը և ապահովի ձեզ համար հարմար կառավարման հնարավորություններ։</p>
<h2>Ինչպես ենք աշխատում</h2>
<p>I MUST-ում մենք ստեղծում ենք բիզնեսի իրական կարիքներին համապատասխան կայքեր։</p>
<p>Աշխատանքը սկսում ենք ընկերության գործունեության, ծառայությունների և նպատակների ուսումնասիրությունից, ապա մշակում համապատասխան կառուցվածքն ու տեխնիկական լուծումը։</p>
<p>Մեր կայքերը կարող են ներառել անհատական դիզայն, բազմալեզու բովանդակություն, հարմար կառավարման համակարգեր, SEO հիմքեր, առցանց գրանցման կամ պատվերի գործառույթներ և այլ հնարավորություններ։</p>
<p>Նախագծի բովանդակությունն ու արժեքը որոշվում են անհատական քննարկման ընթացքում։</p>
<p>Եթե ցանկանում եք ունենալ ավելի ամբողջական թվային ներկայություն, կարող ենք քննարկել ձեր նախագիծն ու առաջարկել համապատասխան <a href="/services/web-development">լուծումը</a>։</p>',
                    'ru' => '<p>При создании нового сайта или переработке существующего важен не только дизайн.</p>
<p>Сайт должен понятно представлять вашу деятельность, помогать клиенту найти нужную информацию и давать вам удобные возможности для управления.</p>
<h2>Как мы работаем</h2>
<p>В I MUST мы создаём сайты, которые отвечают реальным потребностям бизнеса.</p>
<p>Работу мы начинаем с изучения деятельности компании, её услуг и целей, а затем разрабатываем подходящую структуру и техническое решение.</p>
<p>Наши сайты могут включать индивидуальный дизайн, многоязычный контент, удобные системы управления, SEO-основу, онлайн-запись или заказ и другие возможности.</p>
<p>Состав и стоимость проекта определяются в ходе индивидуального обсуждения.</p>
<p>Если вы хотите более полноценного цифрового присутствия, мы можем обсудить ваш проект и предложить подходящее <a href="/ru/services/web-development">решение</a>.</p>',
                    'en' => '<p>When you build a new website or rebuild an existing one, design is not the only thing that matters.</p>
<p>A website should explain what you do clearly, help customers find the information they need and give you convenient ways to manage it.</p>
<h2>How we work</h2>
<p>At I MUST we build websites around the real needs of a business.</p>
<p>We start by studying the company\'s work, services and goals, then design the structure and the technical solution that fit them.</p>
<p>Our websites can include a custom design, multilingual content, an easy content management system, SEO foundations, online booking or ordering and other features.</p>
<p>The scope and cost of each project are agreed in a one-to-one discussion.</p>
<p>If you want a more complete digital presence, we can discuss your project and suggest the right <a href="/en/services/web-development">solution</a>.</p>',
                ],
            ],
            'is-100000-views-a-good-result' => [
                'is_active' => true,
                'published_at' => '2026-12-11',
                'category' => ['hy' => 'Վերլուծություն', 'ru' => 'Аналитика', 'en' => 'Analytics'],
                'author' => $author,
                'title' => ['hy' => 'Գովազդը հավաքել է 100,000 դիտում։ Լա՞վ արդյունք է', 'ru' => 'Реклама набрала 100 000 просмотров. Это хороший результат?', 'en' => 'An ad got 100,000 views. Is that a good result?'],
                'excerpt' => ['hy' => 'Միայն դիտումների թվով հնարավոր չէ գնահատել գովազդը։ Կարևոր է նախապես հասկանալ, թե որ ցուցանիշներով ենք չափելու արդյունքը։', 'ru' => 'Одним числом просмотров рекламу не оценить. Важно заранее понять, по каким показателям мы будем измерять результат.', 'en' => 'You cannot judge an ad by its views alone. Decide in advance which numbers will measure the result.'],
                'cover' => $this->image('blog/analytics.webp', 'posts'),
                'cover_alt' => ['hy' => 'Վաճառքի ձագար՝ շատ հաղորդագրություններից մինչև մի քանի պատվեր', 'ru' => 'Воронка продаж: от множества сообщений к нескольким заказам', 'en' => 'A sales funnel turning many messages into a few orders'],
                'body' => [
                    'hy' => '<p>Գովազդը հավաքել է 100,000 դիտում։ Լա՞վ արդյունք է։ Միայն այդ թվով հնարավոր չէ պատասխանել։</p>
<p>Եթե նպատակը բրենդի ճանաչելիությունն էր, դիտումների և հասանելիության ցուցանիշները կարող են կարևոր լինել։ Բայց եթե նպատակն էր ստանալ ծառայության պատվերներ, պետք է նայել նաև այլ տվյալների.</p>
<ul>
<li>Քանի՞ մարդ հետաքրքրվեց առաջարկով,</li>
<li>Քանի՞սը կապ հաստատեց,</li>
<li>Քանի՞ հարցում էր իրականում համապատասխան,</li>
<li>Քանի՞սը դարձավ վճարովի հաճախորդ։</li>
</ul>
<h2>Երկու արշավ, երկու պատկեր</h2>
<p>Ենթադրենք՝ երկու գովազդային արշավներից առաջինը բերել է 200 հաղորդագրություն, իսկ երկրորդը՝ 40։ Առաջին հայացքից առաջինն ավելի հաջող կարող է թվալ։</p>
<p>Բայց եթե 200 հարցումից ընդամենը երկուսն են վերածվել պատվերի, իսկ 40-ից՝ տասը, պատկերը փոխվում է։</p>
<p>Ահա թե ինչու է կարևոր նախապես հասկանալ, թե որ ցուցանիշներով ենք գնահատելու արդյունքը։ Տվյալներն ինքնանպատակ թվեր չեն։ Դրանք օգնում են տեսնել, թե ինչն է աշխատում, ինչը՝ ոչ, և որտեղ է անհրաժեշտ փոփոխություն կատարել։</p>
<blockquote><p>Լավ մարքեթինգային որոշումները կայացվում են ոչ միայն զգացողությամբ, այլև հասանելի ու ճիշտ մեկնաբանված տվյալների հիման վրա։</p></blockquote>
<p>Եթե ցանկանում եք հասկանալ, թե իրականում ինչ է տալիս ձեր գովազդը, կարող ենք օգնել <a href="/services#catalogue">տվյալների վերլուծությամբ</a>։</p>',
                    'ru' => '<p>Реклама набрала 100 000 просмотров. Это хороший результат? Одним этим числом ответить нельзя.</p>
<p>Если целью была узнаваемость бренда, просмотры и охват действительно могут быть важны. Но если целью были заказы услуги, нужно смотреть и на другие данные:</p>
<ul>
<li>Сколько людей заинтересовались предложением,</li>
<li>Сколько из них связались с вами,</li>
<li>Сколько обращений были действительно подходящими,</li>
<li>Сколько стали платящими клиентами.</li>
</ul>
<h2>Две кампании, две картины</h2>
<p>Допустим, первая из двух рекламных кампаний принесла 200 сообщений, а вторая 40. На первый взгляд первая кажется успешнее.</p>
<p>Но если из 200 обращений в заказ превратились только два, а из 40 десять, картина меняется.</p>
<p>Вот почему важно заранее понять, по каким показателям мы будем оценивать результат. Данные не самоцель. Они помогают увидеть, что работает, что нет и где нужны изменения.</p>
<blockquote><p>Хорошие маркетинговые решения принимаются не только по ощущениям, но и на основе доступных и правильно интерпретированных данных.</p></blockquote>
<p>Если вы хотите понять, что на самом деле приносит ваша реклама, мы можем помочь с <a href="/ru/services#catalogue">анализом данных</a>.</p>',
                    'en' => '<p>An ad got 100,000 views. Is that a good result? That number alone cannot tell you.</p>
<p>If the goal was brand awareness, views and reach may well matter. But if the goal was orders for a service, you need to look at other data too:</p>
<ul>
<li>How many people were interested in the offer,</li>
<li>How many got in touch,</li>
<li>How many of those enquiries were actually relevant,</li>
<li>How many became paying customers.</li>
</ul>
<h2>Two campaigns, two pictures</h2>
<p>Say one of two ad campaigns brought in 200 messages and the other brought in 40. At first glance the first looks more successful.</p>
<p>But if only two of the 200 enquiries turned into orders, and ten of the 40 did, the picture changes.</p>
<p>That is why it matters to decide in advance which numbers will measure the result. Data is not an end in itself. It shows what works, what does not and where something needs to change.</p>
<blockquote><p>Good marketing decisions are made not on instinct alone, but on data that is available and read correctly.</p></blockquote>
<p>If you want to know what your advertising really brings in, we can help with <a href="/en/services#catalogue">data analysis</a>.</p>',
                ],
            ],
            'automating-routine-work-as-a-business-grows' => [
                'is_active' => true,
                'published_at' => '2026-12-10',
                'category' => ['hy' => 'Ավտոմատացում', 'ru' => 'Автоматизация', 'en' => 'Automation'],
                'author' => $author,
                'title' => ['hy' => 'Երբ բիզնեսն աճում է, աճում են նաև մանր աշխատանքները', 'ru' => 'Когда бизнес растёт, растёт и рутина', 'en' => 'When a business grows, so does the routine work'],
                'excerpt' => ['hy' => 'Դիմումները գալիս են կայքից, սոցիալական էջերից և հեռախոսով, իսկ մի մասը կորչում է։ Երբեմն բավական է ճիշտ փոխկապակցել արդեն օգտագործվող գործիքները։', 'ru' => 'Заявки приходят с сайта, из соцсетей и по телефону, а часть из них теряется. Иногда достаточно правильно связать инструменты, которые уже используются.', 'en' => 'Enquiries arrive from the website, social media and the phone, and some get lost. Sometimes it is enough to connect the tools you already use.'],
                'cover' => $this->image('blog/automation.webp', 'posts'),
                'cover_alt' => ['hy' => 'Ատամնանիվներ, որոնք նամակները, զանգերն ու հայտերը միավորում են մեկ տեղում', 'ru' => 'Шестерёнки, объединяющие сообщения, звонки и заявки в одном месте', 'en' => 'Gears bringing messages, calls and forms together in one place'],
                'body' => [
                    'hy' => '<p>Երբ բիզնեսը սկսում է աճել, ավելանում են ոչ միայն հաճախորդները, այլև կազմակերպչական մանր աշխատանքները։</p>
<p>Պատկերացրեք՝ ընկերությունը դիմումներ է ստանում կայքից, Facebook-ից, Instagram-ից և հեռախոսով։ Մի մասը գրանցվում է Excel-ում, մյուսը մնում է Messenger-ում, երրորդը փոխանցվում է աշխատակցին բանավոր։</p>
<p>Արդյունքում հնարավոր է, որ որոշ հարցումներ ուշ մշակվեն կամ ընդհանրապես մոռացվեն։</p>
<h2>Ավելի համակարգված գործընթաց</h2>
<p>Մինչդեռ նույն գործընթացը որոշ դեպքերում կարելի է կազմակերպել ավելի համակարգված։ Օրինակ՝ կայքից ստացված դիմումը կարող է ավտոմատ գրանցվել համապատասխան համակարգում, պատասխանատու աշխատակիցը՝ ստանալ ծանուցում, իսկ հարցման կարգավիճակը՝ պահպանվել մեկ տեղում։</p>
<p>Սա չի նշանակում, որ ամեն բիզնեսի պարտադիր անհրաժեշտ է բարդ CRM կամ թանկարժեք ծրագրային լուծում։ Երբեմն բավական է ճիշտ փոխկապակցել արդեն օգտագործվող գործիքները։</p>
<p>Սակայն ավտոմատացումից առաջ պետք է հասկանալ՝ ինչպես է իրականում աշխատում գործընթացը և որտեղ է առաջանում խնդիրը։</p>
<blockquote><p>Լավ ավտոմատացումը ոչ թե պարզապես տեխնոլոգիա ավելացնելն է, այլ կրկնվող աշխատանքը նվազեցնելն ու մարդկային սխալների հավանականությունը փոքրացնելը։</p></blockquote>
<p>Կարող ենք միասին նայել ձեր գործընթացներին և առաջարկել <a href="/services#catalogue">ավտոմատացման</a> համապատասխան լուծում։</p>',
                    'ru' => '<p>Когда бизнес начинает расти, увеличивается не только число клиентов, но и мелкой организационной работы.</p>
<p>Представьте, что компания получает заявки с сайта, из Facebook, Instagram и по телефону. Часть записывается в Excel, другая остаётся в Messenger, третью передают сотруднику на словах.</p>
<p>В результате какие-то обращения могут обработать с опозданием или вовсе забыть.</p>
<h2>Более системный процесс</h2>
<p>Между тем тот же процесс иногда можно выстроить системнее. Например, заявка с сайта может автоматически попадать в нужную систему, ответственный сотрудник получать уведомление, а статус обращения храниться в одном месте.</p>
<p>Это не значит, что каждому бизнесу обязательно нужна сложная CRM или дорогое программное решение. Иногда достаточно правильно связать инструменты, которые уже используются.</p>
<p>Но прежде чем автоматизировать, нужно понять, как процесс работает на самом деле и где возникает проблема.</p>
<blockquote><p>Хорошая автоматизация это не просто новая технология, а меньше повторяющейся работы и меньше человеческих ошибок.</p></blockquote>
<p>Мы можем вместе посмотреть на ваши процессы и предложить подходящее решение по <a href="/ru/services#catalogue">автоматизации</a>.</p>',
                    'en' => '<p>When a business starts to grow, it gains not only customers but also small organisational tasks.</p>
<p>Imagine a company that receives enquiries from its website, Facebook, Instagram and the phone. Some are logged in Excel, others stay in Messenger, and a third group is passed on to a colleague by word of mouth.</p>
<p>As a result, some enquiries may be handled late or forgotten altogether.</p>
<h2>A more organised process</h2>
<p>In some cases the same process can be run in a far more organised way. An enquiry from the website could be logged in the right system automatically, the person responsible could get a notification, and the status of the request could be kept in one place.</p>
<p>That does not mean every business needs a complex CRM or expensive software. Sometimes it is enough to connect the tools you already use.</p>
<p>But before automating, you need to understand how the process actually works and where the problem appears.</p>
<blockquote><p>Good automation is not about adding technology for its own sake. It is about less repetitive work and fewer human errors.</p></blockquote>
<p>We can look at your processes together and suggest the right <a href="/en/services#catalogue">automation</a> solution.</p>',
                ],
            ],
            'expert-interviews-for-specialists' => [
                'is_active' => true,
                'published_at' => '2026-12-09',
                'category' => ['hy' => 'Անձնական բրենդինգ և PR', 'ru' => 'Личный бренд и PR', 'en' => 'Personal branding & PR'],
                'author' => $author,
                'title' => ['hy' => 'Լավ մասնագետ լինելը և հանրության հետ հասկանալի խոսելը տարբեր հմտություններ են', 'ru' => 'Быть хорошим специалистом и понятно говорить с публикой: два разных навыка', 'en' => 'Being a good specialist and explaining your work clearly are two different skills'],
                'excerpt' => ['hy' => 'Հանրության համար առավել տեսանելի կարող է լինել ոչ թե ամենափորձառու, այլ առավել ակտիվ ներկայացված մասնագետը։ Մասնագիտական հարցազրույցը կարող է փոխել դա։', 'ru' => 'Публике бывает заметнее не самый опытный, а самый активно представленный специалист. Экспертное интервью может это изменить.', 'en' => 'The most visible specialist is not always the most experienced, but the one who shows up most. An expert interview can change that.'],
                'cover' => $this->image('blog/expert-interview.webp', 'posts'),
                'cover_alt' => ['hy' => 'Բազկաթոռ, խոսափող և տեսախցիկ՝ պատրաստ մասնագիտական հարցազրույցի համար', 'ru' => 'Кресло, микрофон и камера, подготовленные для экспертного интервью', 'en' => 'An armchair, a microphone and a camera set up for an expert interview'],
                'body' => [
                    'hy' => '<p>Լավ մասնագետ լինելը և սեփական մասնագիտության մասին հանրության հետ հասկանալի խոսելը տարբեր հմտություններ են։</p>
<p>Հատկապես բժշկական ոլորտում հաճախ կարելի է հանդիպել բժիշկների, որոնք ունեն երկար տարիների փորձ, զբաղվում են բարդ դեպքերով, բայց համացանցում նրանց մասին գրեթե տեղեկություն չկա։ Մինչդեռ նույն ոլորտում կան մասնագետներ, որոնք պարբերաբար հրապարակում են տեսանյութեր, հարցազրույցներ և մասնագիտական բացատրություններ։</p>
<p>Արդյունքում հանրության համար առավել տեսանելի կարող է լինել ոչ թե ամենափորձառու, այլ առավել ակտիվ ներկայացված մասնագետը։</p>
<h2>Մեկ զրույց, շատ նյութեր</h2>
<p>Այս իրավիճակում մասնագիտական հարցազրույցը կարող է կարևոր գործիք դառնալ։ Պատկերացրեք՝ բժիշկը մոտ կես ժամ զրուցում է իր ոլորտի որևէ կարևոր թեմայի շուրջ։ Քննարկվում են տարածված խնդիրները, հաճախ տրվող հարցերը, բուժման տարբեր մոտեցումներն ու այն իրավիճակները, երբ անհրաժեշտ է դիմել մասնագետի։</p>
<p>Նույն զրույցից հնարավոր է ստանալ ամբողջական տեսանյութ, առանձին թեմատիկ հատվածներ, կարճ տեսանյութեր և նույնիսկ հոդվածի հիմք։ Այս նյութերը կարող են տեղադրվել YouTube-ում, կայքում, Facebook-ում, Instagram-ում, LinkedIn-ում և այլ համապատասխան հարթակներում։</p>
<p>Լավ կազմակերպված հարցազրույցը կարող է օգտակար մնալ երկար ժամանակ, հատկապես եթե այն պատասխանում է մարդկանց շարունակաբար հետաքրքրող հարցերին։</p>
<blockquote><p>Մասնագիտական տեսանելիությունը միայն տեսախցիկի առաջ ներկայանալը չէ։ Կարևոր է, թե ինչ գիտելիք է մասնագետը փոխանցում հանրությանը։</p></blockquote>
<p>Հենց այսպիսի զրույցների համար ենք ստեղծել <a href="/services/i-must-talks">I MUST Talks</a> ձևաչափը։</p>',
                    'ru' => '<p>Быть хорошим специалистом и понятно рассказывать публике о своей профессии это разные навыки.</p>
<p>Особенно в медицине часто встречаются врачи с многолетним опытом, которые берутся за сложные случаи, но о которых в интернете почти нет информации. А в той же сфере есть специалисты, которые регулярно публикуют видео, интервью и профессиональные разъяснения.</p>
<p>В итоге публике бывает заметнее не самый опытный, а самый активно представленный специалист.</p>
<h2>Один разговор, много материалов</h2>
<p>В такой ситуации экспертное интервью может стать важным инструментом. Представьте, что врач около получаса говорит на важную тему своей сферы: о распространённых проблемах, частых вопросах, разных подходах к лечению и о том, когда нужно обратиться к специалисту.</p>
<p>Из одного разговора можно получить полное видео, отдельные тематические фрагменты, короткие ролики и даже основу для статьи. Эти материалы можно разместить на YouTube, на сайте, в Facebook, Instagram, LinkedIn и на других подходящих площадках.</p>
<p>Хорошо организованное интервью может оставаться полезным долгое время, особенно если оно отвечает на вопросы, которые людей волнуют постоянно.</p>
<blockquote><p>Профессиональная заметность это не просто появиться перед камерой. Важно, какими знаниями специалист делится с людьми.</p></blockquote>
<p>Именно для таких разговоров мы создали формат <a href="/ru/services/i-must-talks">I MUST Talks</a>.</p>',
                    'en' => '<p>Being a good specialist and talking clearly to the public about your field are two different skills.</p>
<p>In medicine especially, you often meet doctors with many years of experience who take on complex cases, yet there is almost nothing about them online. Meanwhile, others in the same field regularly publish videos, interviews and professional explanations.</p>
<p>As a result, the specialist most visible to the public may not be the most experienced one, but the one who is presented most actively.</p>
<h2>One conversation, many pieces of content</h2>
<p>This is where an expert interview can become an important tool. Imagine a doctor spending about half an hour on an important topic in their field: common problems, frequent questions, different approaches to treatment and the moments when it is time to see a specialist.</p>
<p>One conversation can become a full video, separate topical segments, short clips and even the basis for an article. They can be published on YouTube, a website, Facebook, Instagram, LinkedIn and other relevant platforms.</p>
<p>A well-organised interview can stay useful for a long time, especially when it answers questions people keep asking.</p>
<blockquote><p>Professional visibility is not just about appearing on camera. What matters is the knowledge a specialist shares with the public.</p></blockquote>
<p>We created the <a href="/en/services/i-must-talks">I MUST Talks</a> format for exactly these conversations.</p>',
                ],
            ],
            'one-real-photo-says-more-than-ten-ad-lines' => [
                'is_active' => true,
                'published_at' => '2026-12-08',
                'category' => ['hy' => 'Բովանդակություն', 'ru' => 'Контент', 'en' => 'Content'],
                'author' => $author,
                'title' => ['hy' => 'Մեկ իրական լուսանկարն ավելին է պատմում, քան տասը գովազդային նախադասություն', 'ru' => 'Одна настоящая фотография говорит больше десяти рекламных фраз', 'en' => 'One real photo says more than ten advertising lines'],
                'excerpt' => ['hy' => 'Կարելի է երկար գրել փորձառու թիմի և պատասխանատու մոտեցման մասին, բայց կարելի է նաև ցույց տալ այդ թիմին աշխատանքի ընթացքում։', 'ru' => 'Можно долго писать об опытной команде и ответственном подходе, а можно показать эту команду в работе.', 'en' => 'You can write at length about an experienced team and a responsible approach, or you can show that team at work.'],
                'cover' => $this->image('blog/photo-content.webp', 'posts'),
                'cover_alt' => ['hy' => 'Եռոտանու վրա տեսախցիկ, որը նկարում է իրական աշխատանքային միջավայր', 'ru' => 'Камера на штативе снимает реальное рабочее место', 'en' => 'A camera on a tripod photographing a real workplace'],
                'body' => [
                    'hy' => '<p>Երբեմն մեկ իրական լուսանկարն ավելի շատ բան է պատմում բիզնեսի մասին, քան տասը գովազդային նախադասությունը։</p>
<p>Կարելի է երկար գրել, որ ընկերությունն ունի փորձառու թիմ, ժամանակակից սարքավորումներ և պատասխանատու մոտեցում։ Բայց կարելի է նաև ցույց տալ այդ թիմին աշխատանքի ընթացքում։</p>
<p>Օրինակ՝ արտադրամասի լուսանկարը կարող է ներկայացնել աշխատանքի կազմակերպումը, բժշկական կենտրոնի տեսանյութը՝ միջավայրն ու մասնագետներին, իսկ ռեստորանի կադրերը՝ ուտեստի պատրաստման գործընթացը։</p>
<p>Իրական բովանդակության առավելությունն այն է, որ հաճախորդը տեսնում է ոչ միայն արդյունքը, այլև դրա հետևում կանգնած մարդկանց ու աշխատանքը։</p>
<h2>Գեղեցիկ կադրը դեռ բավարար չէ</h2>
<p>Սակայն պարզապես գեղեցիկ նկարահանելը դեռ բավարար չէ։ Պետք է հասկանալ, թե ինչ պատմություն ենք ներկայացնում, որտեղ է այն հրապարակվելու և ինչ պետք է հասկանա դիտողը։</p>
<p>Նույն նկարահանման ընթացքում կարելի է պատրաստել տարբեր նպատակների համապատասխան նյութեր՝ կայքի համար ներկայացուցչական կադրեր, սոցիալական մեդիայի հրապարակումներ, կարճ տեսանյութեր և գովազդային բովանդակություն։</p>
<blockquote><p>Լավ ֆոտո և վիդեոբովանդակությունը չի փոխարինում իրական որակին։ Այն օգնում է այդ որակը տեսանելի դարձնել։</p></blockquote>
<p>Կարող ենք պլանավորել և իրականացնել ձեր բիզնեսի <a href="/services#catalogue">ֆոտո և վիդեոնկարահանումը</a>։</p>',
                    'ru' => '<p>Иногда одна настоящая фотография рассказывает о бизнесе больше, чем десять рекламных фраз.</p>
<p>Можно долго писать, что у компании опытная команда, современное оборудование и ответственный подход. А можно показать эту команду в работе.</p>
<p>Например, фотография цеха может показать, как организована работа, видео медицинского центра его атмосферу и специалистов, а кадры из ресторана процесс приготовления блюда.</p>
<p>Преимущество реального контента в том, что клиент видит не только результат, но и людей и работу, которые за ним стоят.</p>
<h2>Красивого кадра ещё недостаточно</h2>
<p>Но просто красиво снять ещё недостаточно. Нужно понимать, какую историю мы рассказываем, где она будет опубликована и что должен понять зритель.</p>
<p>За одну съёмку можно подготовить материалы для разных задач: имиджевые кадры для сайта, публикации для соцсетей, короткие ролики и рекламный контент.</p>
<blockquote><p>Хороший фото- и видеоконтент не заменяет реального качества. Он помогает сделать это качество заметным.</p></blockquote>
<p>Мы можем спланировать и провести <a href="/ru/services#catalogue">фото- и видеосъёмку</a> для вашего бизнеса.</p>',
                    'en' => '<p>Sometimes one real photo tells people more about a business than ten advertising lines.</p>
<p>You can write at length that a company has an experienced team, modern equipment and a responsible approach. Or you can show that team at work.</p>
<p>A photo of a workshop can show how the work is organised, a video of a medical centre can show its setting and specialists, and footage from a restaurant can show how a dish is prepared.</p>
<p>The strength of real content is that customers see not only the result, but also the people and the work behind it.</p>
<h2>A beautiful shot is not enough</h2>
<p>But simply shooting something beautifully is not enough. You need to know what story you are telling, where it will be published and what the viewer should take away.</p>
<p>A single shoot can produce material for different goals: showcase shots for the website, social media posts, short videos and advertising content.</p>
<blockquote><p>Good photo and video content does not replace real quality. It helps make that quality visible.</p></blockquote>
<p>We can plan and run <a href="/en/services#catalogue">photo and video production</a> for your business.</p>',
                ],
            ],
            'a-logo-is-not-yet-a-brand' => [
                'is_active' => true,
                'published_at' => '2026-12-07',
                'category' => ['hy' => 'Բրենդինգ', 'ru' => 'Брендинг', 'en' => 'Branding'],
                'author' => $author,
                'title' => ['hy' => 'Լավ լոգոն կարևոր է։ Բայց միայն լոգոն դեռ բրենդ չէ', 'ru' => 'Хороший логотип важен. Но логотип ещё не бренд', 'en' => 'A good logo matters. But a logo alone is not a brand'],
                'excerpt' => ['hy' => 'Լոգո ընտրելուց առաջ կան ավելի կարևոր հարցեր։ Ո՞ւմ համար է ձեր առաջարկը, ինչո՞վ եք տարբերվում և ինչ տոնով եք խոսելու։', 'ru' => 'До выбора логотипа есть вопросы важнее. Для кого ваше предложение, чем вы отличаетесь и каким тоном вы будете говорить?', 'en' => 'Before choosing a logo, there are more important questions. Who is your offer for, what makes you different and in what tone will you speak?'],
                'cover' => $this->image('blog/branding.webp', 'posts'),
                'cover_alt' => ['hy' => 'Լոգոյի սալիկ՝ միևնույն ոճով այցեքարտերով, փաթեթավորմամբ և գունային նմուշներով', 'ru' => 'Плитка с логотипом в окружении визиток, упаковки и образцов цветов в едином стиле', 'en' => 'A logo tile surrounded by matching business cards, packaging and color swatches'],
                'body' => [
                    'hy' => '<p>Լավ լոգոն կարևոր է։ Բայց միայն լոգոն դեռ բրենդ չէ։</p>
<p>Երբ բիզնեսը սկսում է աշխատել իր արտաքին տեսքի վրա, առաջին հարցերից մեկը հաճախ լինում է. «Ի՞նչ լոգո ընտրենք»։ Բայց դրանից առաջ կան ավելի կարևոր հարցեր։</p>
<ul>
<li>Ո՞ւմ համար է նախատեսված մեր առաջարկը։</li>
<li>Ինչո՞վ ենք տարբերվում մրցակիցներից։</li>
<li>Ինչպիսի՞ վերաբերմունք ենք ուզում ձևավորել հաճախորդի մոտ։</li>
<li>Ի՞նչ լեզվով և տոնով ենք հաղորդակցվելու։</li>
</ul>
<h2>Նույն լոգո, տարբեր պատկեր</h2>
<p>Պատկերացրեք՝ երկու ընկերություն օգտագործում են նույնքան գեղեցիկ լոգոներ։ Մեկի կայքը, սոցիալական էջերը, փաթեթավորումը և գովազդը տարբեր ոճերով են ներկայացված։ Մյուսի բոլոր հարթակներում ճանաչելի են նույն գույները, տիպոգրաֆիան, հաղորդակցման ոճն ու արժեքները։</p>
<p>Երկրորդի ներկայությունը հաճախորդի համար կարող է ավելի ամբողջական և հիշվող լինել։</p>
<p>Բրենդինգը ներառում է ոչ միայն վիզուալ ինքնությունը, այլև դիրքավորումը, խոստումը, հաճախորդի փորձառությունը և հաղորդակցման հետևողականությունը։</p>
<blockquote><p>Լոգոն բրենդի ճանաչելի նշանն է։ Իսկ բրենդը այն ամբողջական պատկերացումն է, որը մարդիկ ձևավորում են ձեր բիզնեսի մասին։</p></blockquote>
<p>Եթե պատրաստվում եք ստեղծել կամ թարմացնել ձեր բրենդը, կարող ենք օգնել <a href="/services#catalogue">բրենդինգով և դիզայնով</a>։</p>',
                    'ru' => '<p>Хороший логотип важен. Но логотип сам по себе ещё не бренд.</p>
<p>Когда бизнес начинает работать над своим внешним видом, одним из первых часто звучит вопрос: «Какой логотип выбрать?». Но до него есть вопросы важнее.</p>
<ul>
<li>Для кого предназначено наше предложение?</li>
<li>Чем мы отличаемся от конкурентов?</li>
<li>Какое отношение мы хотим сформировать у клиента?</li>
<li>Каким языком и тоном мы будем общаться?</li>
</ul>
<h2>Одинаковый логотип, разное впечатление</h2>
<p>Представьте две компании с одинаково красивыми логотипами. У одной сайт, соцсети, упаковка и реклама оформлены в разных стилях. У другой на всех площадках узнаются одни и те же цвета, типографика, манера общения и ценности.</p>
<p>Присутствие второй компании может показаться клиенту более цельным и запоминающимся.</p>
<p>Брендинг включает не только визуальный стиль, но и позиционирование, обещание, клиентский опыт и последовательность в коммуникации.</p>
<blockquote><p>Логотип это узнаваемый знак бренда. А бренд это целостное представление, которое складывается у людей о вашем бизнесе.</p></blockquote>
<p>Если вы собираетесь создать или обновить свой бренд, мы можем помочь с <a href="/ru/services#catalogue">брендингом и дизайном</a>.</p>',
                    'en' => '<p>A good logo matters. But a logo on its own is not yet a brand.</p>
<p>When a business starts working on how it looks, one of the first questions is often "Which logo should we choose?". But there are more important questions before that.</p>
<ul>
<li>Who is our offer for?</li>
<li>What makes us different from competitors?</li>
<li>What impression do we want customers to form?</li>
<li>What language and tone will we use?</li>
</ul>
<h2>Equally good logos, different impressions</h2>
<p>Imagine two companies with equally beautiful logos. One presents its website, social media, packaging and ads in different styles. The other uses the same recognisable colors, typography, voice and values everywhere.</p>
<p>The second one can feel more complete and memorable to a customer.</p>
<p>Branding covers not only the visual identity, but also positioning, the promise you make, the customer experience and consistent communication.</p>
<blockquote><p>A logo is the recognisable sign of a brand. The brand is the whole picture people form of your business.</p></blockquote>
<p>If you are about to create or refresh your brand, we can help with <a href="/en/services#catalogue">branding and design</a>.</p>',
                ],
            ],
            'found-on-google-maps-what-next' => [
                'is_active' => true,
                'published_at' => '2026-12-06',
                'category' => ['hy' => 'Տեղային որոնում', 'ru' => 'Локальный поиск', 'en' => 'Local search'],
                'author' => $author,
                'title' => ['hy' => 'Հաճախորդը գտել է ձեզ Google Maps-ում։ Իսկ հետո՞', 'ru' => 'Клиент нашёл вас на Google Maps. А что дальше?', 'en' => 'A customer found you on Google Maps. What happens next?'],
                'excerpt' => ['hy' => 'Google Business Profile-ը պարզապես քարտեզի վրա նշված հասցե չէ։ Թարմ լուսանկարները, ճիշտ տվյալներն ու կարծիքները կարող են որոշել, թե ում կընտրի հաճախորդը։', 'ru' => 'Google Business Profile это не просто адрес на карте. Свежие фото, верные данные и отзывы могут решить, кого выберет клиент.', 'en' => 'A Google Business Profile is more than an address on a map. Fresh photos, accurate details and reviews can decide who a customer chooses.'],
                'cover' => $this->image('blog/google-maps.webp', 'posts'),
                'cover_alt' => ['hy' => 'Տեղորոշման նշիչ քաղաքի քարտեզի վրա, կողքին՝ բիզնեսի քարտ', 'ru' => 'Метка местоположения на карте города, рядом карточка компании', 'en' => 'A location pin on a city map, with a business listing card beside it'],
                'body' => [
                    'hy' => '<p>Հաճախորդը գտել է ձեր ընկերությունը Google Maps-ում։ Իսկ հետո՞։</p>
<p>Պատկերացրեք՝ մարդը փնտրում է մոտակայքում գործող ծառայություն։ Նա բացում է Google Maps-ը, գտնում մի քանի տարբերակ և սկսում համեմատել։</p>
<p>Մեկ կազմակերպության էջում կան թարմ լուսանկարներ, աշխատանքային ժամեր, հեռախոսահամար, ծառայությունների նկարագրություն և հաճախորդների կարծիքներ։ Մյուսի էջում գրեթե ոչինչ չկա, իսկ նշված հեռախոսահամարը վաղուց փոխվել է։</p>
<p>Նույնիսկ եթե երկրորդ կազմակերպությունը շատ լավ ծառայություն է մատուցում, մարդը կարող է ընտրել առաջինին։</p>
<h2>Ավելին, քան հասցե քարտեզի վրա</h2>
<p>Google Business Profile-ը պարզապես քարտեզի վրա նշված հասցե չէ։ Այն բիզնեսի մասին կարևոր տեղեկատվության աղբյուր է և տեղային որոնողական ներկայության բաղադրիչ։</p>
<p>Այստեղ արժեք ունեն ճշգրիտ տվյալները, համապատասխան կատեգորիաները, իրական լուսանկարները, ծառայությունների նկարագրությունները և կարծիքներին պատասխանելը։ Կարևոր է նաև պարբերաբար ստուգել տեղեկատվությունը։</p>
<blockquote><p>Երբեմն բիզնեսին հասնելու ճանապարհին ամենակարևոր խոչընդոտը ոչ թե մրցակցությունն է, այլ պարզապես անհասանելի կամ սխալ ներկայացված տեղեկատվությունը։</p></blockquote>
<p>Կարող ենք կարգավորել և վարել ձեր <a href="/services#catalogue">Google Business Profile-ը</a>։</p>',
                    'ru' => '<p>Клиент нашёл вашу компанию на Google Maps. А что дальше?</p>
<p>Представьте, что человек ищет услугу поблизости. Он открывает Google Maps, находит несколько вариантов и начинает сравнивать.</p>
<p>На странице одной компании есть свежие фотографии, часы работы, номер телефона, описание услуг и отзывы клиентов. На странице другой почти ничего нет, а указанный номер телефона давно сменился.</p>
<p>Даже если вторая компания оказывает отличные услуги, человек может выбрать первую.</p>
<h2>Больше, чем адрес на карте</h2>
<p>Google Business Profile это не просто адрес на карте. Это важный источник информации о бизнесе и часть его присутствия в локальном поиске.</p>
<p>Здесь имеют значение точные данные, подходящие категории, реальные фотографии, описания услуг и ответы на отзывы. Важно и регулярно проверять информацию.</p>
<blockquote><p>Иногда главное препятствие на пути клиента к бизнесу не конкуренция, а просто недоступная или неверная информация.</p></blockquote>
<p>Мы можем настроить и вести ваш <a href="/ru/services#catalogue">Google Business Profile</a>.</p>',
                    'en' => '<p>A customer found your company on Google Maps. What happens next?</p>
<p>Imagine someone looking for a service nearby. They open Google Maps, find a few options and start comparing.</p>
<p>One business has fresh photos, opening hours, a phone number, a description of its services and customer reviews. The other has almost nothing, and the phone number listed changed long ago.</p>
<p>Even if the second business offers an excellent service, the customer may well choose the first.</p>
<h2>More than an address on a map</h2>
<p>A Google Business Profile is more than an address on a map. It is an important source of information about a business and part of its presence in local search.</p>
<p>Accurate details, the right categories, real photos, service descriptions and replies to reviews all count here. It also pays to check the information regularly.</p>
<blockquote><p>Sometimes the biggest obstacle between a customer and a business is not the competition, but information that is missing or wrong.</p></blockquote>
<p>We can set up and manage your <a href="/en/services#catalogue">Google Business Profile</a>.</p>',
                ],
            ],
            'when-the-customer-is-already-searching' => [
                'is_active' => true,
                'published_at' => '2026-12-05',
                'category' => ['hy' => 'Գովազդ', 'ru' => 'Реклама', 'en' => 'Advertising'],
                'author' => $author,
                'title' => ['hy' => 'Երբեմն հաճախորդին պետք չէ համոզել։ Նա արդեն փնտրում է', 'ru' => 'Иногда клиента не нужно убеждать. Он уже ищет', 'en' => 'Sometimes you do not need to convince the customer. They are already searching'],
                'excerpt' => ['hy' => 'Երբ մարդն արդեն որոնում է ծառայությունը, որոնողական գովազդը կարող է արդյունավետ լինել։ Բայց գովազդը, որոնումը և կայքի էջը պետք է աշխատեն միասին։', 'ru' => 'Когда человек уже ищет услугу, поисковая реклама может быть эффективной. Но объявление, запрос и страница сайта должны работать вместе.', 'en' => 'When someone is already searching for a service, search ads can work well. But the ad, the search and the page on your site have to work together.'],
                'cover' => $this->image('blog/search-ads.webp', 'posts'),
                'cover_alt' => ['hy' => 'Որոնման դաշտ, որը տանում է դեպի մեքենա և պտուտակաբանալի', 'ru' => 'Поисковая строка, ведущая к автомобилю и гаечному ключу', 'en' => 'A search bar leading to a car and a wrench'],
                'body' => [
                    'hy' => '<p>Երբեմն հաճախորդին պետք չէ համոզել, որ իրեն ծառայություն է անհրաժեշտ։ Նա արդեն փնտրում է այն։</p>
<p>Պատկերացրեք՝ ձեր մեքենան անսպասելի խափանվել է։ Հավանական է, որ այդ պահին չեք նստելու ու երկար ուսումնասիրելու ավտոսպասարկման կենտրոնների Instagram-ի էջերը։ Փոխարենը կարող եք Google-ում որոնել «ավտոսերվիս Երևան» կամ ավելի կոնկրետ՝ ձեզ անհրաժեշտ ծառայության անունը։</p>
<p>Սա այն իրավիճակներից է, որտեղ որոնողական գովազդը կարող է արդյունավետ լինել։ Google Ads-ի Search արշավները թույլ են տալիս գովազդ ցուցադրել համապատասխան որոնումների դեպքում։</p>
<h2>Գովազդ միացնելը բավարար չէ</h2>
<p>Եթե մարդը փնտրում է կոնկրետ ծառայություն, իսկ գովազդից հետո հայտնվում է ընկերության գլխավոր էջում ու ստիպված է երկար փնտրել այդ ծառայությունը, հնարավոր է՝ պարզապես հեռանա։</p>
<p>Այդ պատճառով գովազդային հայտարարությունը, որոնման հարցումը և կայքի համապատասխան էջը պետք է աշխատեն միասին։ Կարևոր է նաև բացառել ոչ համապատասխան որոնումները, վերահսկել ծախսերը և հասկանալ՝ որ այցելություններն են վերածվում իրական դիմումների։</p>
<blockquote><p>Google Ads-ի արժեքը միայն այցելություններ բերելը չէ։ Կարևոր է հնարավորինս ճիշտ կապել հաճախորդի պահանջը ձեր առաջարկի հետ։</p></blockquote>
<p>Ցանկանո՞ւմ եք քննարկել ձեր բիզնեսի համար որոնողական գովազդը։ <a href="/contact">Կապվեք մեզ հետ</a>։</p>',
                    'ru' => '<p>Иногда клиента не нужно убеждать, что ему нужна услуга. Он уже её ищет.</p>
<p>Представьте, что ваша машина неожиданно сломалась. Скорее всего, в этот момент вы не будете долго изучать страницы автосервисов в Instagram. Вместо этого вы наберёте в Google «автосервис Ереван» или название конкретной нужной услуги.</p>
<p>Это одна из ситуаций, где поисковая реклама может быть эффективной. Поисковые кампании Google Ads позволяют показывать рекламу по подходящим запросам.</p>
<h2>Просто включить рекламу недостаточно</h2>
<p>Если человек ищет конкретную услугу, а после клика по объявлению попадает на главную страницу компании и вынужден долго искать эту услугу, он может просто уйти.</p>
<p>Поэтому объявление, поисковый запрос и нужная страница сайта должны работать вместе. Важно также исключать нерелевантные запросы, контролировать расходы и понимать, какие визиты превращаются в реальные заявки.</p>
<blockquote><p>Ценность Google Ads не только в трафике. Важно как можно точнее связать запрос клиента с вашим предложением.</p></blockquote>
<p>Хотите обсудить поисковую рекламу для своего бизнеса? <a href="/ru/contact">Свяжитесь с нами</a>.</p>',
                    'en' => '<p>Sometimes you do not need to convince a customer that they need a service. They are already looking for it.</p>
<p>Imagine your car suddenly breaks down. At that moment you are unlikely to sit and browse car service centres on Instagram. Instead, you search Google for "car service Yerevan", or for the exact service you need.</p>
<p>This is one of the situations where search advertising can work well. Google Ads Search campaigns let you show ads for relevant searches.</p>
<h2>Switching ads on is not enough</h2>
<p>If someone is looking for a specific service but the ad sends them to the company\'s home page, where they have to hunt for it, they may simply leave.</p>
<p>That is why the ad, the search query and the matching page on your site have to work together. It is also important to exclude irrelevant searches, keep spending under control and know which visits turn into real enquiries.</p>
<blockquote><p>The value of Google Ads is not just bringing in visits. It is connecting what the customer needs with what you offer as closely as possible.</p></blockquote>
<p>Want to discuss search advertising for your business? <a href="/en/contact">Get in touch</a>.</p>',
                ],
            ],
            'right-audience-wrong-ad' => [
                'is_active' => true,
                'published_at' => '2026-12-04',
                'category' => ['hy' => 'Գովազդ', 'ru' => 'Реклама', 'en' => 'Advertising'],
                'author' => $author,
                'title' => ['hy' => 'Գովազդը կարող է հասնել ճիշտ մարդուն, բայց չհետաքրքրել նրան', 'ru' => 'Реклама может дойти до нужного человека и всё равно его не заинтересовать', 'en' => 'An ad can reach the right person and still fail to interest them'],
                'excerpt' => ['hy' => 'Թիրախավորումը որոշում է՝ ում ենք ցույց տալիս գովազդը։ Իսկ բովանդակությունն ու առաջարկը՝ ինչու այդ մարդը պետք է արձագանքի։', 'ru' => 'Таргетинг решает, кому показать рекламу. А контент и предложение решают, почему человек должен откликнуться.', 'en' => 'Targeting decides who sees an ad. The content and the offer decide why that person should respond.'],
                'cover' => $this->image('blog/meta-ads.webp', 'posts'),
                'cover_alt' => ['hy' => 'Երկու հեռախոս գովազդային քարտերով՝ մեկը պարզ, մյուսը իրական լուսանկարներով', 'ru' => 'Два телефона с рекламными карточками: одна простая, другая с реальными фото', 'en' => 'Two phones with ad cards, one plain and one with real photos'],
                'body' => [
                    'hy' => '<p>Գովազդը կարող է հասնել ճիշտ մարդուն, բայց միևնույն է չհետաքրքրել նրան։</p>
<p>Facebook-ում կամ Instagram-ում գովազդ տեղադրելուց առաջ հաճախ ամբողջ ուշադրությունը կենտրոնանում է թիրախային լսարանի ընտրության վրա։ Ո՞ր տարիքն ընտրել։ Ո՞ր հետաքրքրությունները։ Ո՞ր քաղաքը։ Սրանք կարևոր հարցեր են, բայց գովազդի արդյունավետությունը միայն դրանցից կախված չէ։</p>
<h2>Երկու հայտարարություն</h2>
<p>Պատկերացրեք՝ մարդը ցանկանում է վերանորոգել բնակարանը և տեսնում է երկու հայտարարություն։</p>
<p>Առաջինում գրված է. «Մատուցում ենք բարձրորակ վերանորոգման ծառայություններ»։ Երկրորդում ներկայացված են կատարված աշխատանքների իրական լուսանկարներ, աշխատանքի կազմակերպման ընթացքը և հստակ բացատրություն, թե ինչպես է ձևավորվում պատվերը։</p>
<p>Նույն լսարանում երկրորդ հայտարարությունը կարող է ավելի համոզիչ լինել, որովհետև պատասխանում է հաճախորդի իրական հարցերին։</p>
<p>Գովազդում կարևոր են առաջարկը, վիզուալը, տեքստը, վստահության հիմքերը և այն գործողությունը, որը սպասում ենք մարդուց։ Հետո արդեն գալիս են փորձարկումները, տվյալների վերլուծությունը և փոփոխությունները։</p>
<blockquote><p>Թիրախավորումը որոշում է՝ ում ենք ցույց տալիս գովազդը։ Իսկ բովանդակությունն ու առաջարկը՝ ինչու այդ մարդը պետք է արձագանքի։</p></blockquote>
<p>Կարող ենք պատրաստել և վարել ձեր <a href="/services#catalogue">Meta Ads գովազդային արշավները</a>։</p>',
                    'ru' => '<p>Реклама может дойти до нужного человека и всё равно его не заинтересовать.</p>
<p>Перед запуском рекламы в Facebook или Instagram всё внимание часто уходит на выбор целевой аудитории. Какой возраст выбрать? Какие интересы? Какой город? Это важные вопросы, но эффективность рекламы зависит не только от них.</p>
<h2>Два объявления</h2>
<p>Представьте, что человек хочет сделать ремонт в квартире и видит два объявления.</p>
<p>В первом написано: «Оказываем качественные услуги по ремонту». Во втором показаны реальные фотографии выполненных работ, как организован процесс и понятно объяснено, как формируется заказ.</p>
<p>Для той же аудитории второе объявление может оказаться убедительнее, потому что отвечает на реальные вопросы клиента.</p>
<p>В рекламе важны предложение, визуал, текст, причины доверять и действие, которого мы ждём от человека. Дальше идут тесты, анализ данных и изменения.</p>
<blockquote><p>Таргетинг решает, кому мы показываем рекламу. А контент и предложение решают, почему человек должен откликнуться.</p></blockquote>
<p>Мы можем подготовить и вести ваши <a href="/ru/services#catalogue">рекламные кампании в Meta Ads</a>.</p>',
                    'en' => '<p>An ad can reach the right person and still fail to interest them.</p>
<p>Before running ads on Facebook or Instagram, all the attention often goes into choosing the target audience. Which age range? Which interests? Which city? These are important questions, but they are not the only thing that decides how well an ad performs.</p>
<h2>Two ads</h2>
<p>Imagine someone who wants to renovate their flat sees two ads.</p>
<p>The first says: "We provide high-quality renovation services". The second shows real photos of finished work, how the job is organised and a clear explanation of how an order is put together.</p>
<p>For the same audience, the second ad can be more convincing because it answers the customer\'s real questions.</p>
<p>What matters in an ad is the offer, the visual, the text, the reasons to trust you and the action you expect people to take. Then come testing, data analysis and changes.</p>
<blockquote><p>Targeting decides who sees the ad. The content and the offer decide why that person should respond.</p></blockquote>
<p>We can create and run your <a href="/en/services#catalogue">Meta Ads campaigns</a>.</p>',
                ],
            ],
            'posting-every-day-is-not-a-strategy' => [
                'is_active' => true,
                'published_at' => '2026-12-03',
                'category' => ['hy' => 'Սոցիալական մեդիա', 'ru' => 'Соцсети', 'en' => 'Social media'],
                'author' => $author,
                'title' => ['hy' => 'Ամեն օր հրապարակելը դեռ չի նշանակում սոցիալական մեդիան ճիշտ կառավարել', 'ru' => 'Публиковать каждый день ещё не значит правильно вести соцсети', 'en' => 'Posting every day does not mean you are managing social media well'],
                'excerpt' => ['hy' => 'Ամսական 30 գեղեցիկ գրառումից հետո դժվար է պատասխանել մի պարզ հարցի. ի՞նչ փոխվեց բիզնեսի համար։ Սոցիալական մեդիայի ռազմավարությունը հենց այստեղից է սկսվում։', 'ru' => 'После 30 красивых публикаций в месяц трудно ответить на простой вопрос: что изменилось для бизнеса? Именно с него и начинается стратегия в соцсетях.', 'en' => 'After 30 good-looking posts a month, it can be hard to answer one simple question: what changed for the business? That is where a social media strategy starts.'],
                'cover' => $this->image('blog/social-media.webp', 'posts'),
                'cover_alt' => ['hy' => 'Հեռախոս՝ հրապարակումների ցանցով, կողքին՝ բովանդակության օրացույց', 'ru' => 'Телефон с сеткой публикаций рядом с контент-календарём', 'en' => 'A phone with a grid of posts beside a content calendar'],
                'body' => [
                    'hy' => '<p>Պատկերացրեք՝ ընկերությունն ամսական հրապարակում է 30 գրառում։ Դիզայնները գեղեցիկ են, էջը պարբերաբար թարմացվում է, բայց այդ ամենից հետո դժվար է պատասխանել մի պարզ հարցի։</p>
<p>Ի՞նչ փոխվեց բիզնեսի համար։</p>
<p>Գուցե ավելացան հետևորդները։ Գուցե որոշ հրապարակումներ շատ դիտվեցին։ Բայց արդյո՞ք մարդիկ ավելի լավ հասկացան ընկերության ծառայությունները, սկսեցին վստահել բրենդին կամ ավելի հաճախ դիմել նրան։</p>
<h2>Ռազմավարությունը սկսվում է հարցերից</h2>
<p>Սոցիալական մեդիայի ռազմավարությունը հենց այս հարցերից պետք է սկսվի։</p>
<p>Մի հրապարակումը կարող է բացատրել ծառայությունը, մյուսը՝ պատասխանել տարածված հարցի, երրորդը՝ ներկայացնել թիմը, իսկ չորրորդը՝ օգնել հետաքրքրված մարդուն անցնել հաջորդ քայլին։</p>
<p>Ամեն հրապարակում պարտադիր չէ, որ վաճառի։ Ավելին, եթե էջը միայն առաջարկներ ու գովազդներ է հրապարակում, ժամանակի ընթացքում այն կարող է պարզապես կորցնել լսարանի հետաքրքրությունը։</p>
<blockquote><p>Լավ SMM-ը կանոնավոր հրապարակումների մրցույթ չէ։ Դա բիզնեսի և իր լսարանի միջև հետևողական հաղորդակցության կազմակերպումն է։</p></blockquote>
<p>Կարող ենք մշակել և վարել ձեր <a href="/services#catalogue">սոցիալական մեդիայի ռազմավարությունը</a>։</p>',
                    'ru' => '<p>Представьте, что компания публикует 30 постов в месяц. Дизайн красивый, страница регулярно обновляется, но после всего этого трудно ответить на один простой вопрос.</p>
<p>Что изменилось для бизнеса?</p>
<p>Может быть, стало больше подписчиков. Может быть, некоторые публикации набрали много просмотров. Но стали ли люди лучше понимать услуги компании, больше доверять бренду или чаще к нему обращаться?</p>
<h2>Стратегия начинается с вопросов</h2>
<p>Именно с этих вопросов и должна начинаться стратегия в соцсетях.</p>
<p>Одна публикация может объяснить услугу, другая ответить на частый вопрос, третья представить команду, а четвёртая помочь заинтересованному человеку сделать следующий шаг.</p>
<p>Не каждая публикация обязана продавать. Более того, если страница публикует только предложения и рекламу, со временем она может просто потерять интерес аудитории.</p>
<blockquote><p>Хороший SMM это не соревнование в регулярности публикаций. Это последовательное общение бизнеса со своей аудиторией.</p></blockquote>
<p>Мы можем разработать и вести вашу <a href="/ru/services#catalogue">стратегию в соцсетях</a>.</p>',
                    'en' => '<p>Imagine a company that publishes 30 posts a month. The designs look good and the page is updated regularly, yet after all that it is hard to answer one simple question.</p>
<p>What changed for the business?</p>
<p>Maybe the follower count went up. Maybe a few posts got a lot of views. But did people understand the company\'s services better, start trusting the brand or get in touch more often?</p>
<h2>Strategy starts with questions</h2>
<p>These are exactly the questions a social media strategy should start from.</p>
<p>One post can explain a service, another can answer a common question, a third can introduce the team and a fourth can help an interested person take the next step.</p>
<p>Not every post has to sell. In fact, if a page only publishes offers and ads, over time it can simply lose its audience\'s interest.</p>
<blockquote><p>Good social media marketing is not a contest of posting frequency. It is consistent communication between a business and its audience.</p></blockquote>
<p>We can build and run your <a href="/en/services#catalogue">social media strategy</a>.</p>',
                ],
            ],
            'seo-is-not-only-about-budget' => [
                'is_active' => true,
                'published_at' => '2026-12-02',
                'category' => ['hy' => 'SEO', 'ru' => 'SEO', 'en' => 'SEO'],
                'author' => $author,
                'title' => ['hy' => 'Google-ում տեսանելի լինելը միայն մեծ բյուջեի հարց չէ', 'ru' => 'Видимость в Google зависит не только от большого бюджета', 'en' => 'Being visible on Google is not only a question of a big budget'],
                'excerpt' => ['hy' => 'Երկու ընկերություն առաջարկում են նույն ծառայությունը, բայց մեկի կայքը որոնողական համակարգերի համար ավելի հստակ է։ Այստեղ է սկսվում SEO-ի տրամաբանությունը։', 'ru' => 'Две компании предлагают одну и ту же услугу, но сайт одной из них понятнее для поисковых систем. Здесь и начинается логика SEO.', 'en' => 'Two companies offer the same service, but one website is clearer to search engines. That is where the logic of SEO begins.'],
                'cover' => $this->image('blog/seo.webp', 'posts'),
                'cover_alt' => ['hy' => 'Կայք՝ բաժանված առանձին ծառայությունների էջերի, խոշորացույցի տակ', 'ru' => 'Сайт, разделённый на отдельные страницы услуг, под лупой', 'en' => 'A website split into separate service pages under a magnifying glass'],
                'body' => [
                    'hy' => '<p>Google-ում տեսանելի լինելը միայն մեծ բյուջե ունենալու հարց չէ։</p>
<p>Ենթադրենք՝ երկու ընկերություն առաջարկում են նույն ծառայությունը։ Առաջինն ունի գեղեցիկ կայք, բայց ծառայությունները ներկայացված են մեկ ընդհանուր էջում։ Երկրորդի կայքում յուրաքանչյուր ծառայություն ունի առանձին, մանրամասն էջ, որտեղ բացատրվում են աշխատանքի առանձնահատկությունները, պատասխանվում հաճախորդների հաճախակի հարցերին և հասկանալի է՝ ինչպես կապ հաստատել։</p>
<p>Երկրորդ կայքը որոնողական համակարգերի համար կարող է ավելի հստակ ներկայացնել, թե ինչ տեղեկատվություն է առաջարկում։ Այստեղ է սկսվում SEO-ի տրամաբանությունը։</p>
<h2>Ավելին, քան բանալի բառեր</h2>
<p>SEO-ն պարզապես տեքստում հաճախ կրկնվող բանալի բառեր տեղադրելը չէ։ Այն աշխատանք է կայքի կառուցվածքի, տեխնիկական վիճակի, բովանդակության, օգտագործման հարմարավետության և որոնողական պահանջներին համապատասխանության ուղղությամբ։</p>
<p>Օրինակ՝ եթե ունեք բժշկական կենտրոն, «Մեր ծառայությունները» ընդհանուր էջը հաճախ բավարար չէ բոլոր մասնագիտական ուղղությունները պատշաճ ներկայացնելու համար։ Առանձին էջերում հնարավոր է մանրամասն բացատրել ծառայությունը, ներկայացնել մասնագետներին և պատասխանել այն հարցերին, որոնք մարդիկ իրականում տալիս են որոնման ժամանակ։</p>
<p>Իհարկե, ոչ մի SEO աշխատանք ինքնին չի երաշխավորում առաջին հորիզոնականը։ Բայց ճիշտ կառուցված և օգտակար բովանդակությամբ կայքն ավելի լավ հիմք ունի որոնողական տեսանելիությունը զարգացնելու համար։</p>
<blockquote><p>Լավ SEO-ն սկսվում է ոչ թե Google-ին, այլ օգտատիրոջ հարցը հասկանալուց։</p></blockquote>
<p>Կարդացեք ավելին մեր <a href="/services/seo">SEO ծառայության</a> մասին։</p>',
                    'ru' => '<p>Видимость в Google это вопрос не только большого бюджета.</p>
<p>Допустим, две компании предлагают одну и ту же услугу. У первой красивый сайт, но все услуги собраны на одной общей странице. На сайте второй у каждой услуги есть отдельная подробная страница, где объясняются особенности работы, есть ответы на частые вопросы клиентов и понятно, как связаться.</p>
<p>Второй сайт может яснее показать поисковым системам, какую информацию он предлагает. Здесь и начинается логика SEO.</p>
<h2>Больше, чем ключевые слова</h2>
<p>SEO это не просто частое повторение ключевых слов в тексте. Это работа над структурой сайта, его техническим состоянием, контентом, удобством и соответствием поисковым запросам.</p>
<p>Например, если у вас медицинский центр, общей страницы «Наши услуги» часто недостаточно, чтобы как следует представить все направления. На отдельных страницах можно подробно объяснить услугу, представить специалистов и ответить на вопросы, которые люди действительно задают в поиске.</p>
<p>Конечно, никакая работа над SEO сама по себе не гарантирует первое место. Но правильно построенный сайт с полезным контентом имеет лучшую основу для роста видимости в поиске.</p>
<blockquote><p>Хорошее SEO начинается не с Google, а с понимания вопроса пользователя.</p></blockquote>
<p>Подробнее о нашей <a href="/ru/services/seo">работе над SEO</a>.</p>',
                    'en' => '<p>Being visible on Google is not only a question of having a big budget.</p>
<p>Say two companies offer the same service. The first has a beautiful website, but all its services sit on one general page. On the second, every service has its own detailed page that explains how the work is done, answers customers\' frequent questions and makes it clear how to get in touch.</p>
<p>The second website can show search engines more clearly what information it offers. That is where the logic of SEO begins.</p>
<h2>More than keywords</h2>
<p>SEO is not about repeating keywords in the text. It is work on the structure of the site, its technical health, its content, how easy it is to use and how well it matches what people search for.</p>
<p>If you run a medical centre, for example, a general "Our services" page is often not enough to present every specialty properly. Separate pages can explain each service in detail, introduce the specialists and answer the questions people actually type into search.</p>
<p>Of course, no SEO work guarantees the top spot on its own. But a well-built website with useful content has a better foundation for growing its search visibility.</p>
<blockquote><p>Good SEO starts not with Google, but with understanding the user\'s question.</p></blockquote>
<p>Read more about our <a href="/en/services/seo">SEO service</a>.</p>',
                ],
            ],
        ];
    }
}
