<!-- Footer -->
<footer class="site-footer mt-5">
    <div class="footer-top">
        <div class="container-fluid px-4">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="brand-icon brand-icon-sm">
                            <i class="bi bi-shield-shaded"></i>
                        </div>
                        <div>
                            <div class="footer-brand-name">CyberShield Malawi</div>
                            <div class="footer-brand-sub">National Cybercrime Unit</div>
                        </div>
                    </div>
                    <p class="text-muted small lh-lg mb-3">
                        The official cybercrime reporting portal for the Republic of Malawi. 
                        We protect citizens from digital threats and prosecute cybercriminals.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#" class="social-btn"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-btn"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="social-btn"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-3 col-6">
                    <h6 class="footer-heading">Quick Links</h6>
                    <ul class="footer-links">
                        <li><a href="index.php"><i class="bi bi-chevron-right"></i> Home</a></li>
                        <li><a href="report.php"><i class="bi bi-chevron-right"></i> Report Crime</a></li>
                        <li><a href="track.php"><i class="bi bi-chevron-right"></i> Track Complaint</a></li>
                        <li><a href="upload_evidence.php"><i class="bi bi-chevron-right"></i> Upload Evidence</a></li>
                        <li><a href="register.php"><i class="bi bi-chevron-right"></i> Register</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 col-6">
                    <h6 class="footer-heading">Crime Types</h6>
                    <ul class="footer-links">
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Online Fraud</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Identity Theft</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Cyberbullying</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Phishing</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Hacking</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h6 class="footer-heading">Contact & Emergency</h6>
                    <div class="footer-contact-list">
                        <div class="footer-contact-item">
                            <i class="bi bi-telephone-fill text-info"></i>
                            <div>
                                <div class="small text-muted">Emergency Hotline</div>
                                <div class="text-white">+265 01 788 888</div>
                            </div>
                        </div>
                        <div class="footer-contact-item">
                            <i class="bi bi-envelope-fill text-info"></i>
                            <div>
                                <div class="small text-muted">Email Reports</div>
                                <div class="text-white">report@cybershield.mw</div>
                            </div>
                        </div>
                        <div class="footer-contact-item">
                            <i class="bi bi-geo-alt-fill text-info"></i>
                            <div>
                                <div class="small text-muted">Headquarters</div>
                                <div class="text-white">Malawi Police HQ, Lilongwe</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container-fluid px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="text-muted small">
                    &copy; <?php echo date('Y'); ?> CyberShield Malawi — Republic of Malawi National Cybercrime Unit
                </div>
                <div class="d-flex gap-3">
                    <a href="#" class="footer-legal-link">Privacy Policy</a>
                    <a href="#" class="footer-legal-link">Terms of Use</a>
                    <a href="#" class="footer-legal-link">Accessibility</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="<?php echo (isset($isAdmin) && $isAdmin) ? '../' : ''; ?>assets/js/main.js"></script>
<?php if(isset($extraScript)) echo $extraScript; ?>
</body>
</html>
