<?php
/** File: includes/footer.php | Purpose: Reusable page footer and AI Chat Widget | Author: AI-Solutions Dev Team | Year: 2025 */
?>
    </main>

    <!-- AI CHAT WIDGET -->
    <div class="ai-chat-toggle" aria-label="Open AI assistant">
        <i class="fa-solid fa-comments"></i>
        <div class="pulse-dot"></div>
    </div>

    <div class="ai-chat-panel">
        <div class="ai-chat-header">
            <span><i class="fa-solid fa-sparkles" style="margin-right:6px"></i> AI Assistant</span>
            <i class="fa-solid fa-xmark ai-chat-close" style="cursor:pointer"></i>
        </div>
        <div class="ai-chat-body">
            <!-- Messages injected via main.js -->
        </div>
        <div class="ai-chat-suggestions" id="chatSuggestions">
            <!-- Questions chips injected via main.js -->
        </div>
        <form class="ai-chat-footer" id="aiChatForm">
            <input type="text" id="aiChatInput" class="ai-chat-input" placeholder="Type your message..." required autocomplete="off">
            <button type="submit" class="ai-send-btn">
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </form>
    </div>

    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <a href="index.php" class="logo" style="margin-bottom:20px">
                        <img src="/AI Solutions/images/logo.svg" alt="" class="logo-svg" width="32" height="32">
                        <span class="logo-text"><span class="logo-ai">AI</span>-Solutions</span>
                    </a>
                    <p>Innovating the future of work by bridging the gap between human potential and artificial intelligence. Sunderland's premier AI consultancy.</p>
                    <div class="social-icons">
                        <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="solutions.php">Software Solutions</a></li>
                        <li><a href="past-solutions.php">Past Solutions</a></li>
                        <li><a href="feedback.php">Customer Feedback</a></li>
                        <li><a href="articles.php">Articles</a></li>
                        <li><a href="events.php">Events & Gallery</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Our Services</h4>
                    <ul class="footer-links">
                        <li><a href="solution.php?slug=process-automation">Process Automation</a></li>
                        <li><a href="solution.php?slug=predictive-analytics">Predictive Analytics</a></li>
                        <li><a href="solution.php?slug=customer-support">Customer Support</a></li>
                        <li><a href="solution.php?slug=workforce-optimization">Workforce Optimization</a></li>
                        <li><a href="solution.php?slug=rapid-prototyping">Rapid Prototyping</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Get In Touch</h4>
                    <p><i class="fa-solid fa-location-dot" style="margin-right:10px; color:var(--accent-blue)"></i> Innovation House,<br>Sunderland SR1 1AB, UK</p>
                    <p><i class="fa-solid fa-envelope" style="margin-right:10px; color:var(--accent-blue)"></i> info@ai-solutions.co.uk</p>
                    <p><i class="fa-solid fa-phone" style="margin-right:10px; color:var(--accent-blue)"></i> +44 191 000 0000</p>
                    <p><i class="fa-solid fa-clock" style="margin-right:10px; color:var(--accent-blue)"></i> Mon–Fri 9am–5:30pm</p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 AI-Solutions Ltd. All rights reserved. Registered in England & Wales.</p>
                <a href="#" class="back-to-top">Back to top <i class="fa-solid fa-arrow-up"></i></a>
            </div>
        </div>
    </footer>

    <script src="/AI Solutions/js/main.js"></script>
</body>
</html>
