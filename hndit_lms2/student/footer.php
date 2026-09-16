<?php if (!isset($layoutContainerClosed)): ?>
    </div><!-- /layout-container -->
<?php endif; ?>

    <!-- ==================== SITE FOOTER ==================== -->
    <footer class="site-footer" role="contentinfo">
        <div class="footer-inner">

            <!-- Brand -->
            <div class="footer-brand">
                <div class="brand-logos">
                    <div class="brand-logo-icon"><i class="fas fa-graduation-cap"></i></div>
                    <div class="brand-shield-icon"><i class="fas fa-shield-alt"></i></div>
                    <div class="brand-name">SLIATE <span>HNDIT</span></div>
                </div>
                <p class="brand-tagline">
                    Empowering the next generation of IT professionals with practical skills and industry-ready knowledge.
                </p>
                <div class="footer-social-row">
                    <a href="#" class="social-icon-btn" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon-btn" aria-label="X / Twitter"><i class="fab fa-x-twitter"></i></a>
                    <a href="#" class="social-icon-btn" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon-btn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="footer-col-title">Quick Links</h4>
                <ul class="footer-links-list">
                    <li><a href="dashboard.php">Home</a></li>
                    <li><a href="materials.php">Materials</a></li>
                    <li><a href="assignments.php">Assignments</a></li>
                    <li><a href="announcements.php">Announcements</a></li>
                    <li><a href="profile.php">My Profile</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="footer-col-title">Contact Us</h4>
                <ul class="footer-contact-list">
                    <li>
                        <div class="contact-icon-wrap"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="contact-text">Advanced Technological Institute,<br>Kegalle Road, Kegalle District.</div>
                    </li>
                    <li>
                        <div class="contact-icon-wrap"><i class="fas fa-phone-alt"></i></div>
                        <div class="contact-text"><a href="tel:0352222000">035 222 2000</a></div>
                    </li>
                    <li>
                        <div class="contact-icon-wrap"><i class="fas fa-envelope"></i></div>
                        <div class="contact-text"><a href="mailto:info@sliate.ac.lk">info@sliate.ac.lk</a></div>
                    </li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom-wrapper">
            <div class="footer-bottom-bar">
                <span class="footer-copyright">&copy; 2026 SLIATE HNDIT. All rights reserved.</span>
                <span class="footer-credit">
                    Built with <span class="heart">&#9829;</span> by
                    <span class="footer-credit-name">Ravindu</span>
                </span>
                <div class="footer-extra-links">
                    <a href="https://www.sliate.ac.lk" target="_blank" rel="noopener noreferrer">SLIATE</a>
                    <a href="https://www.sliate.ac.lk/kegalle" target="_blank" rel="noopener noreferrer">ATI Kegalle</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Portal modals (root-level) -->
    <div id="announcement-modal-backdrop" class="modal-backdrop" aria-hidden="true">
        <div class="modal-card" role="dialog" aria-modal="true">
            <div class="modal-cover">
                <img id="modal-cover-img" src="" alt="">
                <button type="button" class="modal-close" onclick="closeAnnouncementModal()" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
                <span id="modal-category-badge" class="ann-cat-badge cat-academic" style="position:absolute;bottom:15px;left:15px;">CATEGORY</span>
            </div>
            <div class="modal-body">
                <h3 id="modal-title">Announcement Title</h3>
                <div class="modal-meta">
                    <span id="modal-date"><i class="far fa-clock"></i> Date</span>
                    <span id="modal-author"><i class="far fa-user"></i> Author</span>
                    <span id="modal-event-date" class="ann-event-date" style="display:none;"><i class="far fa-calendar-alt"></i> Event Date</span>
                </div>
                <div id="modal-message" class="modal-message">Announcement full message content...</div>
            </div>
        </div>
    </div>

</body>
</html>
