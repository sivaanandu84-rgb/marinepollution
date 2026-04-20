<?php
// includes/footer.php - No session_start() needed here
?>
</main>

<footer>
    <div class="container footer-content">
        <div class="footer-col">
            <h3><i class="fas fa-water"></i> OceanGuard</h3>
            <p>Raising awareness & inspiring action against marine pollution.</p>
            <div class="socials">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
            </div>
        </div>
        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="plastic.php">Plastic Pollution</a></li>
                <li><a href="industrial.php">Industrial Runoff</a></li>
                <li><a href="impact.php">Ecological Impact</a></li>
                <li><a href="solutions.php">Solutions</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Get Involved</h4>
            <ul>
                <li><a href="action.php">Take Action</a></li>
                <li><a href="#">Beach Cleanups</a></li>
                <li><a href="#">Reduce Plastic</a></li>
                <li><a href="#">Donate</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Newsletter</h4>
            <form action="process_form.php" method="POST" class="newsletter-form">
                <input type="email" name="newsletter_email" placeholder="Your email" required>
                <button type="submit" name="subscribe_newsletter"><i class="fas fa-paper-plane"></i> Subscribe</button>
            </form>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> OceanGuard — Marine Pollution Awareness Project.</p>
    </div>
</footer>

<script src="js/script.js"></script>
</body>
</html>