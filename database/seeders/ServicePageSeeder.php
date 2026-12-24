<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServicePageSeeder extends Seeder
{
    public function run(): void
    {
        Page::updateOrCreate(
            ['slug' => 'our-services'],
            [
                'title' => 'Our Services',
                'content' => 'Every property, land parcel and development proposition comes with its own set of opportunities, procedures and considerations. At KSHETRAM REALTY, we believe in understanding the purpose behind every requirement and providing relevant guidance, assistance and coordination throughout the journey. Our approach extends beyond identifying and facilitating property transactions. We assist our clients in understanding the technical, legal, commercial and procedural aspects associated with acquisition, registration, development and management, helping them make informed decisions and pursue their objectives with greater clarity and confidence.',
                'sections' => [
                    'brand_name' => 'KSHETRAM REALTY',
                    'subtitle' => 'PROCESS & GUIDANCE',
                    'tagline' => 'Understanding Every Opportunity. Navigating Every Step.',
                    'intro' => 'Every property, land parcel and development proposition comes with its own set of opportunities, procedures and considerations. At KSHETRAM REALTY, we believe in understanding the purpose behind every requirement and providing relevant guidance, assistance and coordination throughout the journey. Our approach extends beyond identifying and facilitating property transactions. We assist our clients in understanding the technical, legal, commercial and procedural aspects associated with acquisition, registration, development and management, helping them make informed decisions and pursue their objectives with greater clarity and confidence.',
                    'closing_heading' => 'BEYOND TRANSACTIONS. TOWARDS MEANINGFUL OPPORTUNITIES.',
                    'closing_text' => 'At KSHETRAM REALTY, our role extends beyond identifying a property or facilitating a transaction. We endeavour to bring together market understanding, professional expertise and practical coordination to support our clients through the various stages of their real estate journey.',
                    'closing_tagline' => 'Every requirement has its own process. Every opportunity deserves the right guidance.',
                    'note_heading' => 'IMPORTANT NOTE',
                    'note_text' => "The processes outlined above are indicative and may vary depending on the property's location, classification, title, applicable laws, authority requirements and transaction structure. Due diligence, legal opinions, technical certifications and statutory approvals are subject to the relevant qualified professionals and competent authorities. KSHETRAM REALTY facilitates and coordinates such requirements within the agreed scope; it does not guarantee title, eligibility, permissions, approvals, returns or outcomes.",
                    'background_color' => '#a86e33',
                ],
                'meta_title' => 'Our Services — Kshetram Realty Process & Guidance',
                'meta_description' => 'Explore Kshetram Realty services across Agricultural Land, NA & Commercial Land, Plots & Gated Community Projects, Bungalows & Farmhouses, Land Development, and Real Estate Investments.',
                'is_active' => true,
            ]
        );

        $services = [
            [
                'number_label' => '01',
                'title' => 'Agricultural Land',
                'slug' => 'agricultural-land',
                'short_description' => 'Facilitating the identification, evaluation, acquisition and development of agricultural land for agricultural activities, horticulture, plantations, farmhouses and other permissible purposes.',
                'nature_of_business' => 'Facilitating the identification, evaluation, acquisition and development of agricultural land for agricultural activities, horticulture, plantations, farmhouses and other permissible purposes, subject to applicable land laws and statutory requirements.',
                'image' => 'assets/images/services/agricultural-land.webp',
                'sort_order' => 1,
                'is_active' => true,
                'process_steps' => [
                    [
                        'title' => 'Understanding the Purpose & Budget',
                        'description' => 'Understanding the intended use, location preference, land requirements, budget and overall acquisition objectives.',
                    ],
                    [
                        'title' => 'Land Identification & Evaluation',
                        'description' => 'Identifying suitable land parcels and undertaking a comprehensive assessment of location, accessibility, physical characteristics and ownership particulars.',
                    ],
                    [
                        'title' => 'Title & Ownership Due Diligence',
                        'description' => 'Facilitating examination of title history, ownership records, 7/12 extracts, 8A extracts, mutation entries, encumbrances and other relevant land records through appropriate professionals.',
                    ],
                    [
                        'title' => 'Land-Specific Legal Requirements',
                        'description' => 'Identifying applicable agricultural land purchase restrictions, eligibility conditions and statutory requirements based on the nature and location of the land.',
                    ],
                    [
                        'title' => 'Documentation & Registration',
                        'description' => 'Coordinating the required documentation, preparation of transaction instruments, stamp duty, registration and associated formalities.',
                    ],
                    [
                        'title' => 'Post-Registration Assistance',
                        'description' => "Facilitating follow-up for mutation and endorsement of the purchaser's name in the relevant 7/12 extract and other applicable ownership records.",
                    ],
                    [
                        'title' => 'Development & Further Guidance',
                        'description' => 'Providing guidance and coordination for the intended use of the acquired land, including applicable permissions, land development, horticulture, plantation and other permissible activities.',
                    ],
                ],
            ],
            [
                'number_label' => '02',
                'title' => 'NA & Commercial Land',
                'slug' => 'na-commercial-land',
                'short_description' => 'Identifying and facilitating the acquisition of non-agricultural and commercially designated land parcels for residential, commercial, industrial, institutional and other permissible development purposes.',
                'nature_of_business' => 'Identifying and facilitating the acquisition of non-agricultural and commercially designated land parcels for residential, commercial, industrial, institutional and other permissible development purposes, as applicable.',
                'image' => 'assets/images/services/na-commercial-land.webp',
                'sort_order' => 2,
                'is_active' => true,
                'process_steps' => [
                    [
                        'title' => 'Understanding the Purpose & Budget',
                        'description' => 'Assessing the intended development, commercial objectives, land requirements and investment parameters.',
                    ],
                    [
                        'title' => 'Strategic Location Identification',
                        'description' => 'Researching, identifying and filtering land parcels across established and emerging locations based on connectivity, surrounding developments and future prospects.',
                    ],
                    [
                        'title' => 'Technical Evaluation & Feasibility',
                        'description' => 'Facilitating land-specific technical assessments, surveys and preliminary feasibility studies to understand development suitability and constraints.',
                    ],
                    [
                        'title' => 'Permissions & Development Potential',
                        'description' => 'Examining existing land-use permissions, NA status, zoning, reservations, applicable development regulations and potential future development possibilities.',
                    ],
                    [
                        'title' => 'Legal & Ownership Evaluation',
                        'description' => 'Coordinating title verification, ownership record examination, encumbrance checks and other relevant legal due diligence.',
                    ],
                    [
                        'title' => 'Documentation & Registration',
                        'description' => 'Facilitating legal documentation, transaction finalisation, registration and associated formalities.',
                    ],
                    [
                        'title' => 'Post-Registration Assistance',
                        'description' => "Coordinating mutation and endorsement of the purchaser's name in the relevant property ownership records.",
                    ],
                    [
                        'title' => 'Development Guidance',
                        'description' => 'Extending assistance and coordination for further permissions, statutory compliances and development-related requirements in accordance with the intended use.',
                    ],
                ],
            ],
            [
                'number_label' => '03',
                'title' => 'Plots & Gated Community Projects',
                'slug' => 'plots-gated-community-projects',
                'short_description' => 'Offering ownership plots through our own gated community developments and selected projects of our associates, including senior-citizen-focused community concepts.',
                'nature_of_business' => 'Offering ownership plots through our own gated community developments and selected projects of our associates, with opportunities for residential ownership, planned development and lifestyle-oriented investments, including senior-citizen-focused community concepts.',
                'image' => 'assets/images/services/plots-gated-community.webp',
                'sort_order' => 3,
                'is_active' => true,
                'process_steps' => [
                    [
                        'title' => 'Understanding the Purpose & Budget',
                        'description' => "Understanding the purchaser's requirements, preferred location, plot dimensions, budget and intended use.",
                    ],
                    [
                        'title' => 'Project Identification & Selection',
                        'description' => "Presenting suitable ownership plots within KSHETRAM's gated community projects or developments undertaken by our associates.",
                    ],
                    [
                        'title' => 'Senior Citizen Community Projects',
                        'description' => 'Exploring and undertaking specially conceptualised gated community developments catering to the residential, lifestyle and recreational requirements of senior citizens.',
                    ],
                    [
                        'title' => 'Project & Documentation Assessment',
                        'description' => 'Facilitating examination of land ownership, project approvals, sanctioned layouts, development permissions and relevant statutory documentation.',
                    ],
                    [
                        'title' => 'Booking & Registration',
                        'description' => 'Coordinating plot selection, commercial negotiations, booking formalities, legal documentation and registration.',
                    ],
                    [
                        'title' => 'Plot Development',
                        'description' => 'Undertaking or coordinating applicable infrastructure and plot development works, including internal roads, demarcation, drainage, utilities and other approved facilities.',
                    ],
                    [
                        'title' => 'Bungalow & Farmhouse Development',
                        'description' => 'Facilitating planning, architectural design and construction of bungalows, farmhouses and other permissible structures, subject to approvals.',
                    ],
                    [
                        'title' => 'Property & Land Management',
                        'description' => 'Extending assistance for upkeep, maintenance and management-related requirements, as agreed.',
                    ],
                ],
            ],
            [
                'number_label' => '04',
                'title' => 'Bungalows & Farmhouses',
                'slug' => 'bungalows-farmhouses',
                'short_description' => 'Facilitating the acquisition, planning, development and construction of independent bungalows, farmhouses and countryside residences.',
                'nature_of_business' => 'Facilitating the acquisition, planning, development and construction of independent bungalows, farmhouses and countryside residences, including identification of suitable land and coordination of associated requirements.',
                'image' => 'assets/images/services/bungalows-farmhouses.webp',
                'sort_order' => 4,
                'is_active' => true,
                'process_steps' => [
                    [
                        'title' => 'Understanding the Purpose & Budget',
                        'description' => 'Understanding the desired location, property specifications, lifestyle requirements, construction preferences and overall budget.',
                    ],
                    [
                        'title' => 'Land Identification & Evaluation',
                        'description' => 'Identifying suitable land parcels and undertaking comprehensive physical, technical and ownership assessments.',
                    ],
                    [
                        'title' => 'Title & Legal Due Diligence',
                        'description' => 'Facilitating examination of title history, land records, ownership particulars, encumbrances and other relevant legal aspects.',
                    ],
                    [
                        'title' => 'Construction Feasibility',
                        'description' => 'Assessing permissible land use, development regulations, applicable construction permissions, available building potential and feasibility of the proposed bungalow or farmhouse.',
                    ],
                    [
                        'title' => 'Land-Specific Documentation',
                        'description' => 'Coordinating the documentation required for acquisition and registration, considering the applicable land classification and statutory requirements.',
                    ],
                    [
                        'title' => 'Statutory Permissions',
                        'description' => 'Facilitating the process of obtaining applicable permissions and approvals from the concerned authorities before undertaking construction.',
                    ],
                    [
                        'title' => 'Planning & Construction',
                        'description' => 'Coordinating architectural planning, design, construction and execution through relevant professionals and agencies.',
                    ],
                    [
                        'title' => 'Property & Land Management',
                        'description' => 'Providing assistance for subsequent upkeep, maintenance and management requirements, wherever engaged.',
                    ],
                ],
            ],
            [
                'number_label' => '05',
                'title' => 'Land Development',
                'slug' => 'land-development',
                'short_description' => 'Providing development-oriented guidance and coordination for acquired land parcels, from preliminary assessment and planning to statutory permissions and infrastructure execution.',
                'nature_of_business' => 'Providing development-oriented guidance and coordination for acquired land parcels, from preliminary assessment and planning to statutory permissions, infrastructure development and execution of the proposed works.',
                'image' => 'assets/images/services/land-development.webp',
                'sort_order' => 5,
                'is_active' => true,
                'process_steps' => [
                    [
                        'title' => 'Understanding the Development Objective',
                        'description' => 'Understanding the intended use of the acquired land, proposed development, desired specifications and overall project objectives.',
                    ],
                    [
                        'title' => 'Development Potential Assessment',
                        'description' => 'Evaluating the physical characteristics, land classification, applicable development regulations, feasibility and scope of the proposed development.',
                    ],
                    [
                        'title' => 'Cost & Time Assessment',
                        'description' => 'Preparing preliminary estimates of development costs, infrastructure requirements, project timelines and execution considerations.',
                    ],
                    [
                        'title' => 'Survey & Technical Planning',
                        'description' => 'Coordinating land surveys, measurements, demarcation, architectural planning and preparation of relevant development layouts.',
                    ],
                    [
                        'title' => 'Boundary & Access Coordination',
                        'description' => 'Assisting in addressing site-related issues, access requirements, boundary demarcation and coordination with adjoining landowners, wherever necessary.',
                    ],
                    [
                        'title' => 'Permissions & NOCs',
                        'description' => 'Facilitating applications and coordination for applicable statutory permissions, approvals and No Objection Certificates from concerned authorities.',
                    ],
                    [
                        'title' => 'Development & Execution',
                        'description' => 'Coordinating the execution of approved development works, including site preparation, internal roads, fencing, plotting and other required infrastructure.',
                    ],
                    [
                        'title' => 'Completion & Further Assistance',
                        'description' => 'Coordinating subsequent requirements and providing assistance in relation to the developed property, as agreed.',
                    ],
                ],
            ],
            [
                'number_label' => '06',
                'title' => 'Real Estate Investments',
                'slug' => 'real-estate-investments',
                'short_description' => 'Identifying, evaluating and presenting selected real estate investment opportunities across land, residential, commercial and development-oriented assets.',
                'nature_of_business' => 'Identifying, evaluating and presenting selected real estate investment opportunities across land, residential, commercial and development-oriented assets, with consideration to investment objectives, acquisition value, associated risks and potential future prospects.',
                'image' => 'assets/images/services/real-estate-investments.webp',
                'sort_order' => 6,
                'is_active' => true,
                'process_steps' => [
                    [
                        'title' => 'Understanding Investment Objectives',
                        'description' => "Understanding the investor's purpose, budget, risk appetite, investment horizon, liquidity expectations and anticipated returns.",
                    ],
                    [
                        'title' => 'Market Research & Independent Evaluation',
                        'description' => 'Undertaking preliminary land and property research, location assessment, market comparisons and evaluation of relevant investment propositions.',
                    ],
                    [
                        'title' => 'Identification of Investment Opportunities',
                        'description' => 'Exploring and presenting selected opportunities across general agricultural and non-agricultural land; land parcels falling within proposed government acquisition or infrastructure development areas; locations with potential for future appreciation; developed plots and properties offered under government schemes and by development authorities such as CIDCO; and residential and commercial properties and selected development propositions.',
                    ],
                    [
                        'title' => 'Title & Regulatory Assessment',
                        'description' => 'Facilitating due diligence relating to ownership, title, encumbrances, acquisition notifications, reservations, development restrictions and other material considerations. Particular attention is given to the status and implications of proposed government acquisition.',
                    ],
                    [
                        'title' => 'Investment Feasibility & Tax Considerations',
                        'description' => 'Sharing relevant information on acquisition costs, holding considerations, potential exit options and applicable taxation and capital gains provisions, with specialist professional advice wherever required.',
                    ],
                    [
                        'title' => 'Documentation & Registration',
                        'description' => 'Coordinating transaction documentation, legal formalities, registration and associated procedures.',
                    ],
                    [
                        'title' => 'Post-Acquisition Assistance',
                        'description' => 'Facilitating applicable mutation and ownership record updates and other agreed post-registration requirements.',
                    ],
                    [
                        'title' => 'Ongoing Market & Land Updates',
                        'description' => 'Sharing relevant updates relating to land status, surrounding infrastructure, government notifications, development activity and other material changes that may affect the investment proposition.',
                    ],
                ],
            ],
        ];

        foreach ($services as $item) {
            Service::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
