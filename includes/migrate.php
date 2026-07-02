<?php
/**
 * File: includes/migrate.php
 * Purpose: Auto-create schema and seed content for AI-Solutions
 */

function runDatabaseMigration(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS `article_categories` (
        `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL UNIQUE,
        `slug` VARCHAR(100) NOT NULL UNIQUE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `articles` (
        `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `category_id` INT(11) DEFAULT NULL,
        `title` VARCHAR(255) NOT NULL,
        `slug` VARCHAR(255) NOT NULL UNIQUE,
        `summary` TEXT NOT NULL,
        `content` LONGTEXT NOT NULL,
        `featured_image` VARCHAR(500) NOT NULL,
        `author_name` VARCHAR(100) NOT NULL,
        `author_role` VARCHAR(100) DEFAULT NULL,
        `author_avatar` VARCHAR(10) DEFAULT NULL,
        `published_at` DATE NOT NULL,
        `read_time` INT(11) NOT NULL DEFAULT 5,
        `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
        `status` ENUM('draft','published') NOT NULL DEFAULT 'published',
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_articles_category` (`category_id`),
        INDEX `idx_articles_status` (`status`),
        CONSTRAINT `fk_articles_category` FOREIGN KEY (`category_id`) REFERENCES `article_categories`(`id`) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `customer_feedback` (
        `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `full_name` VARCHAR(100) NOT NULL,
        `company_name` VARCHAR(100) DEFAULT NULL,
        `email` VARCHAR(150) NOT NULL,
        `rating` TINYINT(1) NOT NULL,
        `message` TEXT NOT NULL,
        `is_approved` TINYINT(1) NOT NULL DEFAULT 0,
        `submitted_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_feedback_approved` (`is_approved`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `events` (
        `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(255) NOT NULL,
        `slug` VARCHAR(255) NOT NULL UNIQUE,
        `description` TEXT NOT NULL,
        `event_date` DATE NOT NULL,
        `location` VARCHAR(255) NOT NULL,
        `image_url` VARCHAR(500) DEFAULT NULL,
        `capacity` INT(11) NOT NULL DEFAULT 100,
        `registered_count` INT(11) NOT NULL DEFAULT 0,
        `status` ENUM('upcoming','past','cancelled') NOT NULL DEFAULT 'upcoming',
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `event_registrations` (
        `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `event_id` INT(11) NOT NULL,
        `full_name` VARCHAR(100) NOT NULL,
        `email` VARCHAR(150) NOT NULL,
        `phone` VARCHAR(20) NOT NULL,
        `company` VARCHAR(100) DEFAULT NULL,
        `country` VARCHAR(100) NOT NULL,
        `job_title` VARCHAR(100) DEFAULT NULL,
        `registered_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_reg_event` (`event_id`),
        CONSTRAINT `fk_reg_event` FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `gallery` (
        `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(255) NOT NULL,
        `image_url` VARCHAR(500) NOT NULL,
        `category` ENUM('conferences','workshops','exhibitions','launches','innovation') NOT NULL,
        `caption` TEXT DEFAULT NULL,
        `event_date` DATE DEFAULT NULL,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `case_studies` (
        `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(255) NOT NULL,
        `slug` VARCHAR(255) NOT NULL UNIQUE,
        `client_name` VARCHAR(100) NOT NULL,
        `industry` VARCHAR(100) NOT NULL,
        `featured_image` VARCHAR(500) NOT NULL,
        `problem_statement` TEXT NOT NULL,
        `proposed_solution` TEXT NOT NULL,
        `development_process` TEXT NOT NULL,
        `technologies_used` TEXT NOT NULL,
        `measurable_results` TEXT NOT NULL,
        `client_feedback` TEXT NOT NULL,
        `success_metrics` TEXT DEFAULT NULL,
        `client_since` YEAR DEFAULT NULL,
        `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
        `status` ENUM('draft','published') NOT NULL DEFAULT 'published',
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `software_solutions` (
        `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(255) NOT NULL,
        `slug` VARCHAR(255) NOT NULL UNIQUE,
        `short_description` TEXT NOT NULL,
        `icon_class` VARCHAR(80) DEFAULT 'fa-solid fa-microchip',
        `hero_title` VARCHAR(255) DEFAULT NULL,
        `hero_subtitle` TEXT DEFAULT NULL,
        `overview` TEXT DEFAULT NULL,
        `features` TEXT DEFAULT NULL,
        `benefits` TEXT DEFAULT NULL,
        `implementation_process` TEXT DEFAULT NULL,
        `industries_served` TEXT DEFAULT NULL,
        `success_metrics` TEXT DEFAULT NULL,
        `client_outcomes` TEXT DEFAULT NULL,
        `image_url` VARCHAR(500) DEFAULT NULL,
        `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
        `sort_order` INT(11) NOT NULL DEFAULT 0,
        `status` ENUM('draft','published') NOT NULL DEFAULT 'published',
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    seedDatabaseContent($pdo);
}

function seedDatabaseContent(PDO $pdo): void {
    $count = (int) $pdo->query("SELECT COUNT(*) FROM software_solutions")->fetchColumn();
    if ($count > 0) {
        return;
    }

    $adminHash = password_hash('Admin@1234', PASSWORD_BCRYPT);
    $pdo->prepare("UPDATE admin_users SET password_hash = ? WHERE username = 'admin'")->execute([$adminHash]);

    $categories = [
        ['Future of AI', 'future-of-ai'],
        ['Generative AI', 'generative-ai'],
        ['AI in Healthcare', 'ai-healthcare'],
        ['AI in Manufacturing', 'ai-manufacturing'],
        ['AI Ethics', 'ai-ethics'],
        ['AI Security', 'ai-security'],
        ['Machine Learning', 'machine-learning'],
        ['Workplace Automation', 'workplace-automation'],
        ['Intelligent Systems', 'intelligent-systems'],
        ['Data Analytics', 'data-analytics'],
        ['AI Innovation', 'ai-innovation'],
        ['Digital Transformation', 'digital-transformation'],
    ];
    $catStmt = $pdo->prepare("INSERT IGNORE INTO article_categories (name, slug) VALUES (?, ?)");
    foreach ($categories as $cat) {
        $catStmt->execute($cat);
    }

    $solutions = getSeedSolutions();
    $solStmt = $pdo->prepare("INSERT INTO software_solutions (title, slug, short_description, icon_class, hero_title, hero_subtitle, overview, features, benefits, implementation_process, industries_served, success_metrics, client_outcomes, image_url, is_featured, sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    foreach ($solutions as $s) {
        $solStmt->execute(array_values($s));
    }

    $cases = getSeedCaseStudies();
    $caseStmt = $pdo->prepare("INSERT INTO case_studies (title, slug, client_name, industry, featured_image, problem_statement, proposed_solution, development_process, technologies_used, measurable_results, client_feedback, success_metrics, client_since, is_featured) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    foreach ($cases as $c) {
        $caseStmt->execute(array_values($c));
    }

    $articles = getSeedArticles();
    $artStmt = $pdo->prepare("INSERT INTO articles (category_id, title, slug, summary, content, featured_image, author_name, author_role, author_avatar, published_at, read_time, is_featured) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    foreach ($articles as $a) {
        $artStmt->execute(array_values($a));
    }

    $events = getSeedEvents();
    $evtStmt = $pdo->prepare("INSERT INTO events (title, slug, description, event_date, location, image_url, capacity, status) VALUES (?,?,?,?,?,?,?,?)");
    foreach ($events as $e) {
        $evtStmt->execute(array_values($e));
    }

    $gallery = getSeedGallery();
    $galStmt = $pdo->prepare("INSERT INTO gallery (title, image_url, category, caption, event_date) VALUES (?,?,?,?,?)");
    foreach ($gallery as $g) {
        $galStmt->execute(array_values($g));
    }

    $feedback = getSeedFeedback();
    $fbStmt = $pdo->prepare("INSERT INTO customer_feedback (full_name, company_name, email, rating, message, is_approved) VALUES (?,?,?,?,?,1)");
    foreach ($feedback as $f) {
        $fbStmt->execute(array_values($f));
    }
}

function getSeedSolutions(): array {
    return [
        [
            'AI Process Automation Platform', 'process-automation',
            'Intelligent rule engines that learn from your team\'s patterns to automate complex cross-departmental workflows.',
            'fa-solid fa-arrows-rotate',
            'Automate Complex Workflows with Intelligence',
            'Reduce manual processing by up to 70% with self-learning automation that adapts to your organisation.',
            'Our AI Process Automation Platform transforms repetitive business operations into intelligent, self-optimising workflows. Built for enterprise scale, it connects disparate systems and applies machine learning to identify automation opportunities your teams might miss.',
            json_encode(['Self-learning rule engines that improve with every transaction', 'Visual workflow designer with drag-and-drop logic builder', 'Cross-platform integration with 200+ enterprise connectors', 'Real-time process analytics and bottleneck detection', 'Exception handling with human-in-the-loop escalation', 'Audit trails and compliance logging built in']),
            json_encode(['Cut operational costs by 40–70% within the first year', 'Eliminate human error in high-volume repetitive tasks', 'Free staff to focus on strategic, high-value work', 'Achieve faster turnaround on critical business processes', 'Gain complete visibility into process performance']),
            json_encode(['Discovery workshop to map current workflows', 'Pilot automation on 2–3 high-impact processes', 'Integration with existing ERP, CRM, and HR systems', 'Staff training and change management support', 'Full rollout with continuous optimisation reviews']),
            json_encode(['Financial Services', 'Healthcare', 'Manufacturing', 'Retail', 'Public Sector', 'Logistics']),
            json_encode([['value' => '70%', 'label' => 'Process time reduction'], ['value' => '£1.2M', 'label' => 'Average annual savings'], ['value' => '99.7%', 'label' => 'Automation accuracy']]),
            json_encode(['NorthTech Solutions reduced HR onboarding from 14 days to 3 days', 'NovaBanc eliminated 2,400 hours of manual compliance work annually']),
            'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&q=80', 1, 1
        ],
        [
            'Predictive Analytics Suite', 'predictive-analytics',
            'Turn workforce and operational data into actionable forecasts that help you plan for future demand and growth.',
            'fa-solid fa-chart-line',
            'Forecast the Future with Confidence',
            'AI-powered predictive models that surface trends weeks before they impact your bottom line.',
            'The Predictive Analytics Suite combines advanced machine learning with intuitive executive dashboards. Our forecasting engine analyses historical patterns, seasonal trends, and real-time signals to deliver accurate predictions across demand planning, workforce allocation, and risk management.',
            json_encode(['Multi-variate time-series forecasting with 94% accuracy', 'Anomaly detection for early warning alerts', 'Custom executive dashboards and automated reports', 'What-if scenario modelling and simulation', 'Integration with data warehouses and BI tools', 'Natural language query interface for non-technical users']),
            json_encode(['Anticipate market shifts 3–6 weeks ahead of competitors', 'Optimise inventory and staffing levels dynamically', 'Reduce waste and over-provisioning costs', 'Make data-driven decisions at every organisational level', 'Identify latent risks before they become crises']),
            json_encode(['Data audit and quality assessment', 'Model training on historical datasets', 'Dashboard customisation for key stakeholders', 'Pilot deployment with one business unit', 'Organisation-wide rollout and KPI alignment']),
            json_encode(['Retail & E-commerce', 'Manufacturing', 'Financial Services', 'Energy', 'Supply Chain', 'Telecommunications']),
            json_encode([['value' => '94%', 'label' => 'Forecast accuracy'], ['value' => '3 weeks', 'label' => 'Earlier risk detection'], ['value' => '28%', 'label' => 'Inventory cost reduction']]),
            json_encode(['SteelBridge Engineering prevented £400K in supply chain disruption', 'RetailFirst UK optimised staffing across 47 distribution centres']),
            'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=1200&q=80', 1, 2
        ],
        [
            'Intelligent Customer Support Platform', 'customer-support',
            'NLP-powered omnichannel support that resolves 80% of queries on first contact, reducing pressure on your support teams.',
            'fa-solid fa-headset',
            'Support That Understands Your Customers',
            'Deploy AI chatbots with genuine NLP capabilities across every channel your customers use.',
            'Our Intelligent Customer Support Platform combines conversational AI with deep knowledge base integration. The system understands context, sentiment, and intent — escalating only when human expertise is genuinely required. Deploy across web, mobile, email, Slack, Teams, and WhatsApp from a single management console.',
            json_encode(['Advanced NLP with intent recognition in 40+ languages', 'Omnichannel deployment from one unified console', 'Automatic knowledge base ingestion and updates', 'Sentiment analysis with priority escalation', 'Agent assist mode for hybrid human-AI workflows', 'Customer satisfaction tracking and CSAT analytics']),
            json_encode(['Resolve 80% of tier-1 queries without human intervention', 'Reduce average handle time by 45%', 'Improve customer satisfaction scores by 35%', 'Scale support capacity without proportional headcount growth', 'Gain insights into recurring customer pain points']),
            json_encode(['Knowledge base audit and content structuring', 'Channel integration and branding customisation', 'Pilot with one support queue', 'Agent training on hybrid workflows', 'Full deployment with continuous learning cycles']),
            json_encode(['Technology', 'Healthcare', 'Financial Services', 'E-commerce', 'Telecommunications', 'Education']),
            json_encode([['value' => '80%', 'label' => 'First-contact resolution'], ['value' => '45%', 'label' => 'Handle time reduction'], ['value' => '35%', 'label' => 'CSAT improvement']]),
            json_encode(['Sunderland Marine resolved 38% more tickets with the same team size', 'MedCore NHS Trust handles 3,000 monthly IT queries automatically']),
            'https://images.unsplash.com/photo-1535378917022-10e22dff51df?w=1200&q=80', 1, 3
        ],
        [
            'Smart Workforce Optimization System', 'workforce-optimization',
            'Employee productivity tracking, workforce analytics, and performance dashboards that align talent with business outcomes.',
            'fa-solid fa-users-gear',
            'Align Your Workforce with Business Goals',
            'Data-driven workforce analytics that reveal productivity patterns and optimise team performance.',
            'The Smart Workforce Optimization System provides real-time visibility into how teams work, where friction exists, and how to allocate resources for maximum impact. Performance dashboards give managers actionable insights without invasive surveillance — focusing on outcomes, not activity monitoring.',
            json_encode(['Real-time productivity and collaboration analytics', 'DEX scoring integrated with workforce metrics', 'Customisable performance dashboards per department', 'Automated reporting with scheduled delivery', 'Skills gap analysis and training recommendations', 'Workload balancing and capacity planning tools']),
            json_encode(['Increase team productivity by 25–40%', 'Identify and resolve workflow bottlenecks proactively', 'Improve employee satisfaction through better tooling', 'Make evidence-based hiring and restructuring decisions', 'Reduce burnout with intelligent workload distribution']),
            json_encode(['Baseline assessment of current workforce metrics', 'Dashboard configuration for management tiers', 'Integration with HRIS and project management tools', 'Manager training on analytics interpretation', 'Quarterly optimisation reviews with AI recommendations']),
            json_encode(['Professional Services', 'Manufacturing', 'Healthcare', 'Technology', 'Construction', 'Government']),
            json_encode([['value' => '32%', 'label' => 'Productivity increase'], ['value' => '18%', 'label' => 'Reduced turnover'], ['value' => '2.4×', 'label' => 'Faster issue resolution']]),
            json_encode(['Global E-com improved remote team output by 32% in 90 days', 'NorthTech identified £180K in process inefficiencies through workforce analytics']),
            'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1200&q=80', 1, 4
        ],
        [
            'AI Rapid Prototyping Service', 'rapid-prototyping',
            'Move from concept to functional AI prototype in days. Validate ideas affordably before committing to full-scale development.',
            'fa-solid fa-microchip',
            'From Concept to Prototype in Days',
            'Our sandboxed development environment lets you test AI innovations against real data without massive upfront investment.',
            'The AI Rapid Prototyping Service provides a secure, modular environment where your development teams can build, test, and iterate on AI solutions at unprecedented speed. Low-code interfaces combined with production-grade infrastructure mean you can demonstrate working prototypes to stakeholders within days, not months.',
            json_encode(['Low-code AI model builder with pre-trained templates', 'Secured sandbox with production data mirroring', 'Rapid API deployment and integration testing', 'Collaborative workspace for cross-functional teams', 'Automated documentation and handoff packages', 'Cost-effective pricing from £499/month']),
            json_encode(['Reduce R&D cycles from months to days', 'Validate concepts before major capital investment', 'Demonstrate ROI to stakeholders with working demos', 'De-risk innovation with iterative testing', 'Accelerate time-to-market for new AI products']),
            json_encode(['Requirements workshop and scope definition', 'Sandbox provisioning and data pipeline setup', 'Sprint-based prototype development (5–10 day cycles)', 'Stakeholder demo and feedback collection', 'Production roadmap and scaling plan']),
            json_encode(['Startups', 'Enterprise R&D', 'Consultancies', 'Healthcare Innovation', 'FinTech', 'Retail Technology']),
            json_encode([['value' => '5 days', 'label' => 'Average prototype delivery'], ['value' => '60%', 'label' => 'Cost reduction vs traditional dev'], ['value' => '3×', 'label' => 'Faster stakeholder approval']]),
            json_encode(['Global E-com demonstrated a neural retail tool to investors in 4 days', 'SteelBridge validated predictive maintenance AI before £2M factory upgrade']),
            'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?w=1200&q=80', 1, 5
        ],
    ];
}

function getSeedCaseStudies(): array {
    return [
        ['MedCore NHS Trust — Clinical Onboarding', 'medcore-nhs-trust', 'MedCore NHS Trust', 'Healthcare',
         'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1200&q=80',
         'High digital onboarding bottlenecks for new clinical staff were delaying frontline delivery. New doctors and nurses faced a 14-day wait for essential system access.',
         'Deployed our Smart Workforce Optimization System combined with AI Process Automation to automate kit provisioning, HR verification, and clinical system access workflows.',
         'Six-week phased rollout starting with the cardiology department. Integrated with legacy LDAP, clinical records, and national NHS identity systems. Staff training delivered via micro-learning modules.',
         'Python, TensorFlow, Azure ML, HL7 FHIR APIs, Power Automate, React dashboards',
         'Average setup time reduced from 14 days to 6.7 days. Clinical staff reported 90% increase in Day 1 satisfaction scores. IT ticket volume for onboarding dropped 62%.',
         '"Automating our onboarding with AI-Solutions has removed so much friction for new clinical staff. They can focus on patients instead of filling out digital paperwork." — Laura Spencer, Clinical Lead',
         json_encode([['value' => '52%', 'label' => 'Faster onboarding'], ['value' => '90%', 'label' => 'Day 1 satisfaction'], ['value' => '62%', 'label' => 'Fewer IT tickets']]), 2023, 1],
        ['RetailFirst UK — Omnichannel Helpdesk', 'retailfirst-uk', 'RetailFirst UK', 'Retail',
         'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1200&q=80',
         'Fragmented multi-channel helpdesks caused high staff turnover and slow ticket resolution. Warehouse supervisors spent 2 hours daily on IT tickets.',
         'Implemented the Intelligent Customer Support Platform across Slack, Microsoft Teams, and mobile endpoints, trained on 5 years of internal support logs.',
         '12-week deployment across 47 distribution centres. Knowledge base migration, NLP model fine-tuning on retail-specific terminology, and hybrid agent workflows.',
         'NLP (spaCy), Node.js, Microsoft Bot Framework, Slack API, Elasticsearch, Docker',
         '40% reduction in human-handled tickets. AI handles 3,000 monthly queries. Supervisor IT time reduced from 2 hours to 25 minutes daily.',
         '"The Intelligent Helpdesk Assistant has been a game-changer for our remote staff. 40% of IT issues are now solved instantly." — Sarah Mitchell, Head of People',
         json_encode([['value' => '40%', 'label' => 'Ticket reduction'], ['value' => '3,000', 'label' => 'Monthly AI resolutions'], ['value' => '87%', 'label' => 'Staff satisfaction']]), 2022, 1],
        ['NovaBanc Financial — Compliance Analytics', 'novabanc-financial', 'NovaBanc Financial Services', 'Finance',
         'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&q=80',
         'Manual compliance reporting workflows were prone to human error and required significant late-night data entry. Quarterly audits were a major operational risk.',
         'Built a Predictive Analytics Suite with anomaly detection that flags reporting discrepancies in real-time, aggregating data from 12 legacy banking applications.',
         'Eight-month programme with regulatory approval gates. Parallel running of AI and manual processes for two quarters before full cutover.',
         'Python, Apache Spark, Tableau, PostgreSQL, REST APIs, AES-256 encryption',
         '£240,000 annual saving. Compliance accuracy reached 99.9%. Zero audit non-compliance fines in first year of operation.',
         '"Excellent support team and very impressive tech. The integration with our existing CRM was smooth, and the AI agent\'s NLP is surprisingly sophisticated." — Oliver Wright, CTO',
         json_encode([['value' => '£240K', 'label' => 'Annual savings'], ['value' => '99.9%', 'label' => 'Compliance accuracy'], ['value' => '0', 'label' => 'Audit fines']]), 2024, 1],
        ['SteelBridge Engineering — Predictive Maintenance', 'steelbridge-engineering', 'SteelBridge Engineering', 'Manufacturing',
         'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=1200&q=80',
         'Predictive maintenance gaps meant machinery downtime was mismanaged, causing cascading supply chain delays and stressed production floor workers.',
         'Deployed AI Process Automation and Predictive Analytics on factory floor terminals, connecting workforce availability to production line performance data.',
         'Four-month pilot on Line 3, then scaled to all 8 production lines. IoT sensor integration and custom API development for legacy SCADA systems.',
         'TensorFlow, IoT Edge Computing, Python, Grafana, MQTT, Custom REST APIs',
         '3.2× faster incident resolution. 15% increase in annual output capacity. Unplanned downtime reduced by 41%.',
         '"AI-Solutions transformed how our engineering teams collaborate. Their prototyping platform reduced our R&D cycle by 3 months." — Edward Bennett, CTO',
         json_encode([['value' => '3.2×', 'label' => 'Faster resolution'], ['value' => '15%', 'label' => 'Output increase'], ['value' => '41%', 'label' => 'Less downtime']]), 2022, 1],
        ['NorthTech Solutions — HR Automation', 'northtech-solutions', 'NorthTech Solutions', 'Technology',
         'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1200&q=80',
         'HR onboarding took 2 weeks to fully provision new starters. Cross-departmental handoffs created delays, errors, and poor employee experience.',
         'AI Process Automation Platform automating the complete onboarding pipeline from offer acceptance to Day 1 readiness, integrating HR, IT, and facilities.',
         'Discovery phase mapped 23 manual touchpoints. Automated 18 of them within 8 weeks. Remaining 5 kept as human-in-the-loop with AI-assisted preparation.',
         'Power Automate, Azure AD, SharePoint, Python, Slack integrations',
         'Onboarding reduced from 14 days to 3 days. New starter NPS increased from 42 to 78. HR team reclaimed 30 hours per week.',
         '"We use the analytics tools daily. The insights we now have are invaluable for planning our workforce expansion across three new offices." — David Bellingham, Operations Manager',
         json_encode([['value' => '78%', 'label' => 'Faster onboarding'], ['value' => '78', 'label' => 'New starter NPS'], ['value' => '30hrs', 'label' => 'Weekly HR time saved']]), 2023, 0],
        ['Global E-com — AI Prototype Validation', 'global-ecom', 'Global E-com Ltd', 'E-commerce',
         'https://images.unsplash.com/photo-1556740758-90de374c12ad?w=1200&q=80',
         'The innovation team needed to validate a neural-network retail recommendation engine but lacked budget for a 6-month traditional development cycle.',
         'AI Rapid Prototyping Service delivered a working prototype in 5 days, trained on anonymised transaction data in a secured sandbox environment.',
         '5-day sprint: Day 1–2 data pipeline, Day 3–4 model training, Day 5 stakeholder demo. Followed by 2-week iteration based on board feedback.',
         'PyTorch, FastAPI, React, Docker, AWS SageMaker, Redis',
         'Prototype secured £2.4M Series B funding. Full product launched 4 months later (vs projected 14 months). Recommendation accuracy hit 89% in A/B tests.',
         '"The AI Prototyping Platform allowed us to demonstrate a complex neural-network based retail tool to stakeholders in just four days. The speed is absolutely unmatched." — Aaliyah Ahmed, Innovation Lead',
         json_encode([['value' => '5 days', 'label' => 'Prototype delivery'], ['value' => '£2.4M', 'label' => 'Funding secured'], ['value' => '89%', 'label' => 'Recommendation accuracy']]), 2024, 0],
    ];
}

function getSeedArticles(): array {
    $img = fn($id) => "https://images.unsplash.com/photo-$id?w=800&q=80";
    $content = fn($sections) => implode("\n\n", $sections);

    return [
        [1, 'The Future of AI in the Modern Workplace', 'future-ai-modern-workplace',
         'How artificial intelligence is reshaping roles, responsibilities, and the very nature of work across UK industries.',
         $content(['## A New Chapter for Knowledge Work', 'Artificial intelligence is no longer confined to research laboratories. Across the United Kingdom, organisations are deploying AI systems that augment human decision-making, automate routine cognitive tasks, and create entirely new categories of work.', 'The shift is particularly visible in professional services, where AI copilots now draft reports, analyse contracts, and surface insights from datasets that would take analysts weeks to process manually.', '## What Leaders Must Prepare For', 'Successful AI adoption requires more than technology procurement. It demands cultural change, upskilling programmes, and clear governance frameworks that employees trust.', 'Organisations that treat AI as a replacement for workers will struggle. Those that position it as an amplifier of human capability will thrive.', '## Our Perspective', 'At AI-Solutions, we have observed that the most successful deployments share three characteristics: executive sponsorship, employee co-design, and measurable outcome tracking from day one.']),
         $img('1677442136019-21780ecad995'), 'Sarah Mitchell', 'Head of Research', 'SM', '2025-01-15', 8, 1],
        [2, 'Generative AI: Beyond the Hype Cycle', 'generative-ai-beyond-hype',
         'Practical applications of generative AI that deliver measurable business value, not just impressive demos.',
         $content(['## Separating Signal from Noise', 'Generative AI captured public imagination in 2023, but the real opportunity lies in domain-specific applications where quality and accuracy matter more than creative flair.', '## Enterprise Use Cases That Work', 'Document summarisation, code generation with human review, personalised customer communications, and synthetic data generation for model training are delivering ROI today.', '## Implementation Guidance', 'Start with bounded use cases, establish evaluation metrics, and build feedback loops that improve model outputs over time.']),
         $img('1620712943543-bcc4688e7485'), 'James Okafor', 'AI Strategist', 'JO', '2025-02-03', 6, 0],
        [3, 'AI in Healthcare: Transforming Patient Outcomes', 'ai-healthcare-patient-outcomes',
         'From diagnostic assistance to operational efficiency, AI is making healthcare more accessible and effective.',
         $content(['## Clinical Decision Support', 'AI systems trained on anonymised clinical data are helping physicians identify patterns that human review alone might miss, particularly in radiology and pathology.', '## Operational Transformation', 'Beyond clinical applications, AI is revolutionising hospital operations — automating scheduling, optimising bed allocation, and streamlining the onboarding of clinical staff.', '## Ethical Considerations', 'Patient data privacy, algorithmic bias, and the need for human oversight remain critical concerns that responsible AI vendors must address transparently.']),
         $img('1576091160399-112ba8d25d1d'), 'Dr. Priya Sharma', 'Healthcare AI Lead', 'PS', '2025-01-28', 7, 0],
        [4, 'Smart Manufacturing: AI on the Factory Floor', 'ai-manufacturing-factory-floor',
         'How predictive maintenance and workforce analytics are revolutionising UK manufacturing.',
         $content(['## The Connected Factory', 'Modern manufacturing facilities generate terabytes of sensor data daily. AI transforms this raw signal into actionable intelligence about equipment health, production quality, and workforce efficiency.', '## Predictive Maintenance in Practice', 'By analysing vibration patterns, temperature trends, and operational cycles, AI models can predict equipment failures days or weeks before they occur.', '## Workforce Integration', 'The most effective implementations connect machine intelligence with human expertise, ensuring that AI recommendations reach the right person at the right time.']),
         $img('1581091226825-a6a2a5aee158'), 'David Clarke', 'Manufacturing Consultant', 'DC', '2025-02-18', 6, 0],
        [5, 'Building Ethical AI Systems: A Practical Framework', 'ethical-ai-practical-framework',
         'A step-by-step approach to ensuring your AI deployments are fair, transparent, and accountable.',
         $content(['## Why Ethics Cannot Be an Afterthought', 'As AI systems make increasingly consequential decisions, organisations face growing scrutiny from regulators, customers, and employees.', '## Our Five-Pillar Framework', '1. Fairness auditing across demographic groups\n2. Transparency in model decision logic\n3. Human oversight for high-stakes decisions\n4. Data governance and consent management\n5. Continuous monitoring for drift and bias', '## Getting Started', 'Begin with an AI ethics impact assessment before any deployment. Document decisions, involve diverse stakeholders, and publish your principles publicly.']),
         $img('1507003211169-0a1dd7228f2d'), 'Elena Vasquez', 'Ethics & Compliance', 'EV', '2025-03-05', 9, 0],
        [6, 'AI Security: Protecting Intelligent Systems', 'ai-security-protecting-systems',
         'The unique security challenges posed by AI systems and how to defend against adversarial attacks.',
         $content(['## A New Attack Surface', 'AI models introduce vulnerabilities that traditional cybersecurity frameworks were not designed to address, including data poisoning, model inversion, and prompt injection.', '## Defence Strategies', 'Implement input validation, output filtering, model versioning with rollback capability, and regular adversarial testing as standard practice.', '## Regulatory Landscape', 'The UK AI Safety Institute and emerging EU AI Act requirements mean security is rapidly becoming a compliance imperative, not just a technical concern.']),
         $img('1555949963-aa79dcee981c'), 'Marcus Chen', 'Security Architect', 'MC', '2025-03-12', 7, 0],
        [7, 'Machine Learning Trends Shaping 2025', 'machine-learning-trends-2025',
         'From federated learning to small language models, the trends that will define enterprise ML this year.',
         $content(['## Smaller, Smarter Models', 'The trend toward efficient, domain-specific models is accelerating. Organisations are finding that smaller models trained on proprietary data often outperform general-purpose giants.', '## Federated Learning', 'Training models across distributed datasets without centralising sensitive data is becoming practical, particularly in healthcare and financial services.', '## MLOps Maturity', 'The gap between experimental notebooks and production-grade ML pipelines is closing, thanks to improved tooling and established best practices.']),
         $img('1697577418970-95d99b5a55cf'), 'Aaliyah Ahmed', 'ML Engineering Lead', 'AA', '2025-02-25', 6, 0],
        [8, 'Workplace Automation Without Displacing People', 'workplace-automation-people-first',
         'A people-first approach to automation that enhances rather than replaces human contribution.',
         $content(['## The Automation Paradox', 'Studies consistently show that well-implemented automation increases job satisfaction by removing tedious tasks and creating space for meaningful work.', '## Change Management Essentials', 'Successful automation programmes invest as much in people as technology: communication, training, role redesign, and celebration of human-AI collaboration wins.', '## Measuring What Matters', 'Track employee satisfaction alongside efficiency metrics. The best automation projects improve both simultaneously.']),
         $img('1522071820081-009f0129c71c'), 'Jonathan Marshall', 'Change Management', 'JM', '2025-01-20', 5, 0],
        [9, 'Designing Intelligent Systems for Complex Environments', 'intelligent-systems-complex-environments',
         'Architectural patterns for building AI systems that operate reliably in messy, real-world conditions.',
         $content(['## Beyond the Lab', 'AI systems that perform flawlessly in controlled environments often struggle with production data drift, edge cases, and integration complexity.', '## Resilient Architecture', 'Design for graceful degradation, implement confidence scoring on all outputs, and maintain human escalation paths for uncertain decisions.', '## Continuous Learning', 'The most valuable intelligent systems improve over time through structured feedback loops and periodic retraining on fresh data.']),
         $img('1485827404703-89b55fcc595e'), 'Thomas Clarke', 'Systems Architect', 'TC', '2025-03-01', 8, 0],
        [10, 'Data Analytics as the Foundation of AI Success', 'data-analytics-ai-foundation',
         'Why data quality and analytics maturity determine whether your AI investments succeed or fail.',
         $content(['## Garbage In, Garbage Out — Still True', 'The most sophisticated AI model cannot compensate for poor data quality, inconsistent schemas, or siloed information stores.', '## Building Analytics Maturity', 'Organisations should progress through descriptive, diagnostic, predictive, and prescriptive analytics stages before attempting advanced AI deployments.', '## Practical Steps', 'Invest in data cataloguing, establish data stewardship roles, and create a single source of truth before scaling AI initiatives.']),
         $img('1460925895917-afdab827c52f'), 'Rachel Kim', 'Data Analytics Director', 'RK', '2025-02-10', 6, 0],
        [11, 'Driving AI Innovation in Conservative Industries', 'ai-innovation-conservative-industries',
         'How to introduce AI innovation in sectors that are traditionally slow to adopt new technology.',
         $content(['## Understanding Resistance', 'Conservative industries often have valid reasons for caution: regulatory constraints, safety requirements, and decades of proven processes.', '## The Pilot Programme Approach', 'Small, bounded pilots with clear success metrics build credibility and create internal champions who advocate for broader adoption.', '## Case in Point', 'Our work with NHS trusts and financial services firms demonstrates that patient, evidence-based innovation wins trust over aggressive disruption.']),
         $img('1451187580459-43490279c0fa'), 'Edward Bennett', 'Innovation Director', 'EB', '2025-03-18', 7, 0],
        [12, 'Digital Transformation: The AI Accelerant', 'digital-transformation-ai-accelerant',
         'Why AI is the missing piece in most digital transformation programmes — and how to integrate it effectively.',
         $content(['## Transformation Fatigue', 'Many organisations have invested heavily in digital transformation without seeing proportional returns. AI offers a path to unlock the value trapped in those investments.', '## Integration Over Isolation', 'AI should not be a separate initiative. Embed intelligence into existing digital workflows, customer journeys, and operational processes.', '## The Roadmap', 'Assess digital maturity, identify high-friction processes, deploy targeted AI solutions, measure outcomes, and scale what works. This iterative approach delivers compounding returns.']),
         $img('1516321318423-f06f85e504b3'), 'Sarah Mitchell', 'Head of Research', 'SM', '2025-03-22', 8, 0],
        [7, 'How AI is Transforming HR Departments Across the UK', 'ai-transforming-hr-uk',
         'From automated kit provisioning to neural-network talent discovery, AI is redefining human-centric organisations.',
         $content(['## The HR Technology Revolution', 'Human Resources departments across the UK are experiencing their most significant transformation since the introduction of cloud-based HRIS platforms.', '## Practical Applications Today', 'Automated onboarding, intelligent policy chatbots, predictive attrition modelling, and skills-based workforce planning are moving from pilot to production.', '## Looking Ahead', 'The HR leaders who embrace AI as a strategic partner — not merely a cost-cutting tool — will build the most engaged, productive workforces of the next decade.']),
         $img('1521737714862-8a389f41b203'), 'Sarah Mitchell', 'Head of Research', 'SM', '2025-01-10', 8, 0],
        [12, 'The Future of Digital Employee Experience in 2025', 'future-dex-2025',
         'What UK businesses must prepare for as hybrid work models evolve with predictive technology.',
         $content(['## DEX as a Board-Level Priority', 'Digital Employee Experience has moved from IT metric to strategic imperative. Boards now recognise that digital friction directly impacts productivity, retention, and innovation capacity.', '## Key Trends', 'Unified endpoint management, AI-powered self-service, proactive issue resolution, and personalised digital workspaces are defining the 2025 DEX landscape.', '## Action Items', 'Measure your current DEX baseline, identify top friction points, deploy targeted AI interventions, and track improvement monthly.']),
         $img('1497366216548-37526070297c'), 'James Okafor', 'AI Strategist', 'JO', '2025-02-14', 6, 0],
        [11, 'Rapid AI Prototyping: Why Speed Defines Competitive Advantage', 'rapid-prototyping-competitive-advantage',
         'How speed-to-market with AI solutions is becoming the primary differentiator for SMEs and enterprises alike.',
         $content(['## The Cost of Slow Innovation', 'Traditional AI development cycles of 6–18 months mean that by the time a solution launches, the market opportunity may have shifted or competitors may have moved first.', '## The Prototyping Advantage', 'Rapid prototyping compresses validation cycles to days, allowing organisations to test hypotheses, secure stakeholder buy-in, and iterate based on real feedback.', '## Getting Started', 'Identify one high-value use case, provision a sandbox environment, and commit to a 5-day sprint. The learning from that sprint will inform every subsequent AI investment.']),
         $img('1531482615710-729636e30c4b'), 'Priya Sharma', 'Innovation Lead', 'PS', '2024-11-05', 5, 0],
    ];
}

function getSeedEvents(): array {
    return [
        ['AI in the Workplace Summit 2025', 'ai-workplace-summit-2025',
         'A deep dive into generative AI and its practical applications for UK-based HR and IT departments. Join 500+ technology leaders for keynotes, workshops, and networking.',
         '2025-09-15', 'Newcastle Civic Centre, Newcastle upon Tyne',
         'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&q=80', 500, 'upcoming'],
        ['AI-Solutions Product Launch: Intelligent Support 2.0', 'intelligent-support-launch',
         'See the first public demo of our next-generation customer support platform, featuring native integration with popular CRM and helpdesk systems.',
         '2025-10-03', 'Online Webinar (Registration Required)',
         'https://images.unsplash.com/photo-1591115765373-5207764f72e7?w=800&q=80', 1000, 'upcoming'],
        ['Northern Tech Innovation Expo', 'northern-tech-expo',
         'Part of the Sunderland Software City initiative. We will showcase our latest rapid prototypes, predictive analytics dashboards, and workforce optimisation tools.',
         '2025-11-22', 'Sunderland Software Centre, Sunderland',
         'https://images.unsplash.com/photo-1781029711345-66284b01a066?w=800&q=80', 300, 'upcoming'],
        ['AI Ethics & Governance Workshop', 'ai-ethics-workshop',
         'A half-day workshop for compliance officers and technology leaders on building ethical AI governance frameworks aligned with UK and EU regulations.',
         '2025-12-10', 'Innovation House, Sunderland SR1 1AB',
         'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=800&q=80', 50, 'upcoming'],
    ];
}

function getSeedGallery(): array {
    return [
        ['AI Summit Keynote — Newcastle 2024', 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&q=80', 'conferences', 'Our CEO delivering the opening keynote at the Northern AI Summit', '2024-09-15'],
        ['Workshop at Sunderland Software Centre', 'https://images.unsplash.com/photo-1515187027835-9f39895811a5?w=600&q=80', 'workshops', 'Hands-on AI prototyping workshop for local SMEs', '2024-11-08'],
        ['DEX Monitoring Live Demo', 'https://images.unsplash.com/photo-1551434678-e076c223a692?w=600&q=80', 'exhibitions', 'Live demonstration of our Digital Experience Monitoring platform', '2024-10-22'],
        ['Intelligent Support 1.0 Launch', 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=600&q=80', 'launches', 'Product launch event attended by 200+ enterprise clients', '2024-06-14'],
        ['Team Innovation Session', 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&q=80', 'innovation', 'Internal hackathon exploring generative AI applications', '2024-12-01'],
        ['Healthcare AI Pilot Presentation', 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=600&q=80', 'conferences', 'Presenting clinical onboarding results to NHS stakeholders', '2024-08-20'],
        ['Northern Tech Expo Exhibition Stand', 'https://images.unsplash.com/photo-1781029711345-66284b01a066?w=600&q=80', 'exhibitions', 'Our exhibition stand at the 2024 Northern Tech Expo', '2024-11-22'],
        ['Client Prototyping Workshop — Global E-com', 'https://images.unsplash.com/photo-1553877522-43269d4ea984?w=600&q=80', 'workshops', '5-day rapid prototyping sprint with Global E-com innovation team', '2024-07-10'],
        ['AI Ethics Panel Discussion', 'https://images.unsplash.com/photo-1475721027785-f74eccf3e6df?w=600&q=80', 'conferences', 'Panel on responsible AI deployment in regulated industries', '2024-05-18'],
        ['Manufacturing AI Showcase', 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=600&q=80', 'exhibitions', 'Demonstrating predictive maintenance AI at SteelBridge Engineering', '2024-04-12'],
        ['Innovation Hub Networking Evening', 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=600&q=80', 'innovation', 'Monthly networking event at our Sunderland Innovation House', '2024-03-28'],
        ['University Partnership Demo Day', 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=600&q=80', 'workshops', 'Collaboration showcase with University of Sunderland CS students', '2024-02-15'],
        ['Global AI Innovation Keynote', 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&q=80', 'conferences', 'Industry leaders discussing the future of neural networks.', '2025-03-10'],
        ['Future Tech Hall', 'https://images.unsplash.com/photo-1781029711345-66284b01a066?w=600&q=80', 'exhibitions', 'A glimpse into the future of enterprise software.', '2025-02-15'],
        ['AI Engineering Deep Dive', 'https://images.unsplash.com/photo-1697577418970-95d99b5a55cf?w=600&q=80', 'workshops', 'Our engineers collaborating on new AI models.', '2025-01-20'],
        ['Humanoid Robotics Showcase', 'https://images.unsplash.com/photo-1697577418970-95d99b5a55cf?w=600&q=80', 'innovation', 'Demonstrating the latest in robotics at our innovation lab.', '2025-04-05'],
        ['Tech Summit 2025', 'https://images.unsplash.com/photo-1781029711345-66284b01a066?w=600&q=80', 'conferences', 'Networking with international tech visionaries.', '2025-03-22'],
        ['AI Design Sprint', 'https://images.unsplash.com/photo-1697577418970-95d99b5a55cf?w=600&q=80', 'workshops', 'Rapid prototyping sessions with our design team.', '2025-02-28'],
    ];
}

function getSeedFeedback(): array {
    return [
        ['Jonathan Marshall', 'Sunderland Marine', 'j.marshall@sunderlandmarine.com', 5, 'Since deploying the Intelligent Customer Support Platform, our IT team has reduced ticket resolution time by 38%. It is like adding five senior engineers to the team overnight.'],
        ['Aaliyah Ahmed', 'Global E-com Ltd', 'a.ahmed@globalecom.ie', 5, 'The AI Rapid Prototyping Service allowed us to demonstrate a complex neural-network based retail tool to stakeholders in just four days. The speed is absolutely unmatched.'],
        ['David Bellingham', 'NorthTech Solutions', 'd.bellingham@northtech.co.uk', 4, 'We use the Predictive Analytics Suite daily. While the initial setup took longer than expected for our legacy hardware, the insights we now have are invaluable for planning.'],
        ['Laura Spencer', 'MedCore NHS Trust', 'l.spencer@medcore.nhs.uk', 5, 'Automating our onboarding with AI-Solutions has removed so much friction for new clinical staff. They can focus on patients instead of filling out digital paperwork.'],
        ['Thomas Clarke', 'SteelBridge Engineering', 't.clarke@steelbridge.co.uk', 5, 'The predictive analytics dashboard helped us spot a potential supply chain bottleneck three weeks before it actually happened. Saved us a small fortune in logistics costs.'],
        ['Oliver Wright', 'NovaBanc Financial', 'o.wright@novabanc.com', 4, 'Excellent support team and very impressive technology. The integration with our existing CRM was smooth, and the AI agent NLP capabilities are surprisingly sophisticated.'],
        ['Edward Bennett', 'SteelBridge Engineering', 'e.bennett@steelbridge.co.uk', 5, 'AI-Solutions transformed how our engineering teams collaborate. Their prototyping platform reduced our R&D cycle by three months.'],
        ['Sarah Mitchell', 'MedCore NHS Trust', 's.mitchell@medcore.nhs.uk', 5, 'The Intelligent Customer Support Platform has been a game-changer for our remote staff. 40% of IT issues are now solved instantly without human intervention.'],
    ];
}
