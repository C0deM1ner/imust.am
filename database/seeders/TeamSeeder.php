<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

/**
 * Seeds the team profiles in hy, ru and en, co-founders first. Profiles are matched by their English name,
 * so edits made in Nova are never overwritten. Photos and missing surnames are added in Nova.
 */
class TeamSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->members() as $order => $member) {
            if (TeamMember::withoutGlobalScopes()->where('name->en', $member['name']['en'])->exists()) {
                continue;
            }

            TeamMember::create($member + ['order' => $order + 1]);
        }
    }

    public function members(): array
    {
        return [
            [
                'name' => ['hy' => 'Սամվել Շահնազարյան', 'ru' => 'Самвел Шахназарян', 'en' => 'Samvel Shahnazaryan'],
                'headline' => ['hy' => 'Համահիմնադիր, ռազմավարության ղեկավար | Մարքեթինգ, PR և տվյալների լրագրություն', 'ru' => 'Сооснователь, руководитель по стратегии | Маркетинг, PR и журналистика данных', 'en' => 'Co-Founder & Head of Strategy | Marketing, PR & Data Journalism'],
                'bio' => [
                    'hy' => 'Մարքեթինգի, հանրային կապերի և լրագրության մասնագետ՝ ռազմավարական պլանավորման, թվային հաղորդակցության, բովանդակության և հետազոտական աշխատանքի փորձով։ I MUST-ում պատասխանատու է ռազմավարական ուղղության, հաճախորդների կարիքների ուսումնասիրության և նախագծերի հաղորդակցական լուծումների մշակման համար։',
                    'ru' => 'Специалист по маркетингу, связям с общественностью и журналистике с опытом стратегического планирования, цифровых коммуникаций, работы с контентом и исследований. В I MUST отвечает за стратегическое направление, изучение потребностей клиентов и разработку коммуникационных решений для проектов.',
                    'en' => 'A marketing, public relations and journalism specialist with experience in strategic planning, digital communication, content and research. At I MUST, Samvel is responsible for strategic direction, understanding client needs and developing communication solutions for projects.',
                ],
            ],
            [
                'name' => ['hy' => 'Միքայել Ափոյան', 'ru' => 'Микаел Апоян', 'en' => 'Mikael Apoyan'],
                'headline' => ['hy' => 'Համահիմնադիր, մարքեթինգային ստրատեգ | Շուկայի հետազոտություն և բրենդի զարգացում', 'ru' => 'Сооснователь, маркетинговый стратег | Исследование рынка и развитие брендов', 'en' => 'Co-Founder & Marketing Strategist | Market Research & Brand Development'],
                'bio' => [
                    'hy' => "I MUST մարքեթինգային գործակալության համահիմնադիր և մարքեթինգային ռազմավարության մասնագետ։ Զբաղվում է շուկայի և մրցակցային միջավայրի ուսումնասիրությամբ, բրենդների դիրքավորմամբ, առաջխաղացման ռազմավարությունների մշակմամբ և իրականացմամբ։\nՈւնի սպառողական ապրանքների շուկայում և խոշոր կազմակերպությունների հետ աշխատանքի փորձ, այդ թվում՝ Yerevan Chocolate Company-ի, Sovrano-ի և Roshen ապրանքանիշի նախագծերում։",
                    'ru' => "Сооснователь маркетингового агентства I MUST и специалист по маркетинговой стратегии. Занимается исследованием рынка и конкурентной среды, позиционированием брендов, разработкой и реализацией стратегий продвижения.\nИмеет опыт работы на рынке потребительских товаров и с крупными компаниями, в том числе в проектах Yerevan Chocolate Company, Sovrano и бренда Roshen.",
                    'en' => "Co-founder of I MUST Marketing Agency and a marketing strategy specialist. Mikael works on market and competitor research, brand positioning, and developing and implementing promotion strategies.\nExperienced in the consumer goods market and with large organizations, including projects for Yerevan Chocolate Company, Sovrano and the Roshen brand.",
                ],
            ],
            [
                'name' => ['hy' => 'Նարեկ', 'ru' => 'Нарек', 'en' => 'Narek'],
                'headline' => ['hy' => 'Վճարովի գովազդի և ավտոմատացման մասնագետ | Վիդեոարտադրություն', 'ru' => 'Специалист по платной рекламе и автоматизации | Видеопроизводство', 'en' => 'Paid Media & Automation Specialist | Video Production'],
                'bio' => [
                    'hy' => 'Մասնագիտացած է Meta Ads-ի, գովազդային հարթակների կառավարման, թվային ավտոմատացման և վիդեոարտադրության մեջ։ Ունի հայկական և միջազգային նախագծերի հետ աշխատանքի փորձ։',
                    'ru' => 'Специализируется на Meta Ads, управлении рекламными платформами, цифровой автоматизации и видеопроизводстве. Имеет опыт работы с армянскими и международными проектами.',
                    'en' => 'Specializes in Meta Ads, ad platform management, digital automation and video production. Experienced with Armenian and international projects.',
                ],
            ],
            [
                'name' => ['hy' => 'Նորիկ', 'ru' => 'Норик', 'en' => 'Norik'],
                'headline' => ['hy' => 'Full-stack ծրագրավորող | Laravel և Nova', 'ru' => 'Full-stack разработчик | Laravel и Nova', 'en' => 'Full-Stack Developer | Laravel & Nova'],
                'bio' => [
                    'hy' => 'Ստեղծում է կայքեր և անհատական կառավարման համակարգեր՝ առանձնահատուկ ուշադրություն դարձնելով հաճախորդի ինքնուրույն բովանդակային կառավարման հնարավորություններին։',
                    'ru' => 'Создаёт сайты и индивидуальные системы управления, уделяя особое внимание тому, чтобы клиент мог сам управлять контентом.',
                    'en' => 'Builds websites and custom content management systems, with particular attention to letting clients manage their own content.',
                ],
            ],
            [
                'name' => ['hy' => 'Մերի', 'ru' => 'Мери', 'en' => 'Meri'],
                'headline' => ['hy' => 'Լրագրող, մասնագիտական հարցազրույցների հաղորդավար', 'ru' => 'Журналист, ведущий профессиональных интервью', 'en' => 'Journalist & Professional Interview Host'],
                'bio' => [
                    'hy' => 'Լրագրող և հեռուստահաղորդավար։ I MUST-ում վարում է մասնագիտական հարցազրույցներ՝ օգնելով մասնագետներին իրենց գիտելիքներն ու փորձառությունը ներկայացնել կառուցվածքային և հասանելի ձևով։',
                    'ru' => 'Журналист и телеведущий. В I MUST ведёт профессиональные интервью и помогает специалистам рассказывать о своих знаниях и опыте структурно и доступно.',
                    'en' => 'A journalist and TV host. At I MUST, Meri hosts professional interviews, helping specialists present their knowledge and experience in a structured, accessible way.',
                ],
            ],
            [
                'name' => ['hy' => 'Ռուզաննա', 'ru' => 'Рузанна', 'en' => 'Ruzanna'],
                'headline' => ['hy' => 'Կադրի մասնակից և կարճ տեսանյութերի ստեղծող', 'ru' => 'Участник съёмок и автор коротких видео', 'en' => 'On-Camera Talent & Short-Form Video Creator'],
                'bio' => [
                    'hy' => 'Մասնակցում է ներկայացուցչական և սոցիալական մեդիայի տեսաբովանդակության ստեղծմանը՝ որպես կադրի մասնակից, մոդել և կարճ տեսանյութերի ստեղծող։ Կարող է ներգրավվել նաև հաղորդավարական աշխատանքներում՝ ըստ նախագծի և գործառույթի հաստատման։',
                    'ru' => 'Участвует в создании представительского видеоконтента и видео для соцсетей как участник съёмок, модель и автор коротких видео. Может также работать ведущим, если это подтверждено для конкретного проекта.',
                    'en' => 'Takes part in creating company and social media video content as on-camera talent, a model and a short-form video creator. Can also host, depending on the project and once the role is confirmed.',
                ],
            ],
            [
                'name' => ['hy' => 'Էլեն', 'ru' => 'Элен', 'en' => 'Elen'],
                'headline' => ['hy' => 'Բրենդ և գրաֆիկական դիզայներ', 'ru' => 'Бренд-дизайнер и графический дизайнер', 'en' => 'Brand & Graphic Designer'],
                'bio' => [
                    'hy' => 'Մշակում է լոգոներ, բրենդների վիզուալ ինքնություն, սոցիալական մեդիայի դիզայններ և թվային գրաֆիկական նյութեր։',
                    'ru' => 'Разрабатывает логотипы, визуальную идентичность брендов, дизайн для соцсетей и цифровые графические материалы.',
                    'en' => 'Designs logos, brand identities, social media graphics and digital graphic materials.',
                ],
            ],
            [
                'name' => ['hy' => 'Կարապետ', 'ru' => 'Карапет', 'en' => 'Karapet'],
                'headline' => ['hy' => 'Տպագրական և ներկայացուցչական դիզայներ', 'ru' => 'Дизайнер полиграфии и презентационных материалов', 'en' => 'Print & Editorial Designer'],
                'bio' => [
                    'hy' => 'Մասնագիտացած է տպագրական դիզայնի, մենյուների, կատալոգների և այլ ներկայացուցչական նյութերի ձևավորման մեջ։',
                    'ru' => 'Специализируется на полиграфическом дизайне, оформлении меню, каталогов и других представительских материалов.',
                    'en' => 'Specializes in print design, menus, catalogues and other presentation materials.',
                ],
            ],
        ];
    }
}
