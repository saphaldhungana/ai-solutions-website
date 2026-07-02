<?php
/** 
 * File: assistant.php 
 * Purpose: Local AI Virtual Assistant Logic Engine (Zero-API Dependency)
 * Author: AI-Solutions Dev Team 
 * Year: 2025
 */

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

/**
 * AI_Engine Class
 * Handles sophisticated intent matching and response generation without external APIs.
 */
class AI_Solutions_Engine {
    private $knowledge_base = [
        'greetings' => [
            'keywords' => ['hello', 'hi', 'hey', 'greetings', 'morning', 'afternoon', 'evening'],
            'responses' => [
                "Hello! I am the AI-Solutions Virtual Assistant. How can I assist you with your digital employee experience today?",
                "Hi there! Welcome to AI-Solutions. I'm here to help you explore our AI-powered software solutions. What's on your mind?",
                "Greetings! I'm your dedicated AI consultant. How can I help you innovate today?"
            ]
        ],
        'company_info' => [
            'keywords' => ['who are you', 'what is ai-solutions', 'about the company', 'sunderland', 'mission', 'vision', 'location'],
            'responses' => [
                "AI-Solutions is a Sunderland-based startup dedicated to revolutionizing the digital employee experience (DEX). Our mission is to promote and deliver the future of work through innovative AI software.",
                "We are located in the heart of Sunderland, UK. We focus on assisting industries globally with software solutions to rapidly address digital friction and boost engineering innovation.",
                "AI-Solutions stands out by integrating advanced virtual assistants and affordable prototyping. Our commitment is to support people at work through high-end digital engineering."
            ]
        ],
        'services' => [
            'keywords' => ['services', 'solutions', 'what do you do', 'product', 'software', 'offer'],
            'responses' => [
                "We offer five core software solutions:\n1. AI Process Automation Platform\n2. Predictive Analytics Suite\n3. Intelligent Customer Support Platform\n4. Smart Workforce Optimization System\n5. AI Rapid Prototyping Service\n\nVisit our Software Solutions page to learn more about each product.",
                "Our core expertise lies in AI-powered tools that speed up design and engineering. From process automation to rapid AI prototyping, we help businesses proactively solve digital challenges."
            ]
        ],
        'automation' => [
            'keywords' => ['automation', 'workflow', 'process', 'automate'],
            'responses' => [
                "Our AI Process Automation Platform uses self-learning rule engines to automate complex cross-departmental workflows. Clients typically see 40-70% reduction in process time. Visit solution.php?slug=process-automation for full details."
            ]
        ],
        'workforce' => [
            'keywords' => ['workforce', 'productivity', 'employee', 'optimization', 'dex'],
            'responses' => [
                "The Smart Workforce Optimization System provides real-time productivity analytics, performance dashboards, and DEX scoring. It helps managers align talent with business outcomes without invasive monitoring."
            ]
        ],
        'support_platform' => [
            'keywords' => ['chatbot', 'helpdesk', 'customer support', 'nlp', 'omnichannel'],
            'responses' => [
                "Our Intelligent Customer Support Platform delivers NLP-powered omnichannel support with 80% first-contact resolution. It integrates with Slack, Teams, web, and mobile from a single console."
            ]
        ],
        'dex' => [
            'keywords' => ['dex', 'digital experience', 'employee experience', 'workplace', 'friction'],
            'responses' => [
                "Digital Employee Experience (DEX) is our specialty. Our AI tools identify and resolve software/hardware issues before they impact your staff, ensuring a smooth and productive digital workflow.",
                "By monitoring DEX, we help companies improve employee satisfaction and innovation by removing the technical hurdles that often slow down engineering teams."
            ]
        ],
        'prototyping' => [
            'keywords' => ['prototype', 'prototyping', 'innovation', 'mvp', 'build'],
            'responses' => [
                "Our AI-based prototyping solution is a unique selling point. We help you build functional prototypes rapidly and affordably, allowing you to test innovations without massive upfront investment.",
                "Need to validate an idea? Our AI Prototyping Platform can turn concepts into working models in a fraction of the time required by traditional development."
            ]
        ],
        'pricing' => [
            'keywords' => ['price', 'cost', 'subscription', 'plan', 'monthly', 'affordable'],
            'responses' => [
                "We offer transparent, affordable pricing: \n- **Basic**: £499/mo (Perfect for Startups)\n- **Professional**: £999/mo (For growing enterprises)\n- **Enterprise**: Custom pricing for maximum impact.\n\nYou can find more details on our Solutions page.",
                "AI innovation shouldn't break the bank. Our tiers start at £499/mo, and all plans include our core AI monitoring features. Which plan would best suit your current team size?"
            ]
        ],
        'contact' => [
            'keywords' => ['contact', 'help', 'talk to person', 'reach out', 'email', 'phone', 'support', 'inquiry'],
            'responses' => [
                "You can reach us through the 'Contact Us' form on our website. Just provide your details and job requirements, and our team in Sunderland will get back to you shortly.",
                "For specific job requirements, please fill out the Inquiry form. We'll need your name, company, and project details to provide a tailored AI solution.",
                "Our Sunderland office is ready to help. You can also visit our Contact page to find our phone number and direct email address."
            ]
        ],
        'past_solutions' => [
            'keywords' => ['past', 'history', 'case studies', 'portfolio', 'example', 'experience'],
            'responses' => [
                "We have handled numerous successes, from optimizing HR workflows for global finance firms to implementing DEX monitoring for large-scale engineering agencies.",
                "Our history includes helping Sunderland-based firms and international clients reduce digital friction by over 40% through AI automation. Check out our 'Past Solutions' page for details!"
            ]
        ],
        'events' => [
            'keywords' => ['events', 'promotions', 'gallery', 'photos', 'upcoming', 'expo'],
            'responses' => [
                "We are active in the Sunderland tech scene! You can view photos of our recent promotional events and see upcoming tech summits on our 'Events' and 'Gallery' pages.",
                "AI-Solutions regularly hosts and attends innovation expos. Our gallery showcases our commitment to community and global tech expansion."
            ]
        ]
    ];

    /**
     * Finds the best response based on input message.
     */
    public function getResponse($message) {
        $message = strtolower($message);
        
        // Check for direct matches/keywords
        foreach ($this->knowledge_base as $intent => $data) {
            foreach ($data['keywords'] as $keyword) {
                if (strpos($message, $keyword) !== false) {
                    $responses = $data['responses'];
                    return $responses[array_rand($responses)];
                }
            }
        }

        // Fallback for unknown queries
        return "That's an interesting question! While I don't have a specific answer for that right now, I'd love to help you find out. Would you like to check our 'Solutions' page or send a direct inquiry to our Sunderland team?";
    }
}

try {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    $userMessage = $data['message'] ?? '';
    
    if (empty($userMessage)) {
        echo json_encode(['error' => 'No message provided']);
        exit();
    }

    $engine = new AI_Solutions_Engine();
    $reply = $engine->getResponse($userMessage);

    // Simulate a slight delay for "Processing" feel (handled by JS, but good to have a small sleep here too)
    // usleep(500000); // 0.5 seconds

    echo json_encode([
        'reply' => $reply,
        'status' => 'success',
        'timestamp' => date('Y-m-d H:i:s')
    ]);

} catch (Exception $e) {
    error_log("AI Engine Error: " . $e->getMessage());
    echo json_encode(['error' => 'The assistant is undergoing maintenance. Please try again later.']);
}
?>
